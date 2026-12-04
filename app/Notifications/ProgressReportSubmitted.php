<?php

namespace App\Notifications;

use App\Models\ProjectProgress;
use Illuminate\Notifications\Notification;

class ProgressReportSubmitted extends Notification
{
    public function __construct(public ProjectProgress $progress) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $this->progress->loadMissing(['project', 'reporter']);

        return [
            'title' => 'Laporan progres baru',
            'message' => "{$this->progress->reporter->name} mengirim laporan progres {$this->progress->progress_percentage}% untuk proyek {$this->progress->project->project_name}.",
            'project_id' => $this->progress->project_id,
            'progress_id' => $this->progress->id,
            'url' => route('projects.progress.index', $this->progress->project_id, false),
        ];
    }
}
