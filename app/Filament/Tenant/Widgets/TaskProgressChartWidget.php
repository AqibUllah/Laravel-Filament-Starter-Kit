<?php

namespace App\Filament\Tenant\Widgets;

use App\Enums\PriorityEnum;
use App\Enums\TaskStatusEnum;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersForm;
use Illuminate\Support\Carbon;

class TaskProgressChartWidget extends ChartWidget
{
    use HasFiltersForm;

    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        $filters = [];

        if ($status = $this->filters['status'] ?? null) {
            $filters[] = ucfirst($status).' Tasks';
        } else {
            $filters[] = 'All Tasks';
        }

        if ($projectId = $this->filters['project'] ?? null) {
            $project = Project::find($projectId);
            if ($project) {
                $filters[] = "in {$project->name}";
            }
        }

        if ($assigneeId = $this->filters['assignee'] ?? null) {
            $user = User::find($assigneeId);
            if ($user) {
                $filters[] = "assigned to {$user->name}";
            }
        }

        $days = $this->filters['dateRange'] ?? 30;
        $filters[] = "over last {$days} days";

        return implode(' ', $filters);
    }

    public function filtersForm(Schema $schema): Schema
    {
        $currentTeam = Filament::getTenant();

        return $schema->components([
            Select::make('status')
                ->options(TaskStatusEnum::class),
            Select::make('project')
                ->options(Project::pluck('name', 'id')
                    ->toArray()),
            Select::make('priority')
                ->options(PriorityEnum::class),
            Select::make('assignee')
                ->options(User::whereHas('teams', function ($query) use ($currentTeam) {
                    $query->where('team_id', $currentTeam?->id);
                })->pluck('name', 'id')->toArray()),
            Select::make('dateRange')
                ->default('30')
                ->options([
                    '7' => 'Last 7 days',
                    '30' => 'Last 30 days',
                    '90' => 'Last 90 days',
                    '365' => 'Last year',
                ]),
        ]);
    }

    protected function getData(): array
    {
        $currentTeam = Filament::getTenant();

        if (! $currentTeam) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $days = (int) ($this->filters['dateRange'] ?? 30);

        // Get task completion data for the selected date range
        $completedTasks = Task::when($this->filters['project'] ?? null, function ($q, $project) {
            $q->where('project_id', $project);
        })
            ->when($this->filters['status'] ?? null, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($this->filters['priority'] ?? null, function ($q, $priority) {
                $q->where('priority', $priority);
            })
            ->when($this->filters['assignee'] ?? null, function ($q, $assignee) {
                $q->where('assigned_by', $assignee);
            })
            ->where('updated_at', '>=', Carbon::now()->subDays($days))
            ->get()
            ->groupBy(function ($task) {
                return $task->updated_at->format('Y-m-d');
            });

        $labels = [];
        $completedData = [];

        // Generate the selected date range
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dateLabel = Carbon::now()->subDays($i)->format('M d');

            $labels[] = $dateLabel;
            $completedData[] = $completedTasks->get($date, collect())->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Tasks Completed',
                    'data' => $completedData,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
