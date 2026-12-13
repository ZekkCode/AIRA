<?php

namespace App\Events;

use App\Models\PatientScheduleSelection;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QueueUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public PatientScheduleSelection $selection,
        public string $action,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('queue.global'),
            new Channel('queue.schedule.'.$this->selection->doctor_schedule_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'queue.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'selection_id' => $this->selection->id,
            'doctor_schedule_id' => $this->selection->doctor_schedule_id,
            'appointment_date' => optional($this->selection->appointment_date)->toDateString(),
            'status' => $this->selection->status,
            'queue_estimate' => $this->selection->queue_estimate,
            'is_priority' => (bool) $this->selection->is_priority,
            'updated_at' => optional($this->selection->updated_at)?->toIso8601String(),
        ];
    }
}
