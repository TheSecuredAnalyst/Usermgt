<?php

namespace App\Enums;

enum VisitorStatus: string
{
    case NewAssigned = 'New/Assigned';
    case Contacted = 'Contacted';
    case VisitScheduled = 'Visit Scheduled';
    case Visited = 'Visited';
    case Completed = 'Completed';
    case PendingFollowUp = 'Pending Follow-up';
    case NotInterested = 'Not Interested/Closed';

    public function label(): string
    {
        return $this->value;
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::NewAssigned => 'gray',
            self::Contacted => 'blue',
            self::VisitScheduled => 'indigo',
            self::Visited => 'purple',
            self::Completed => 'green',
            self::PendingFollowUp => 'amber',
            self::NotInterested => 'red',
        };
    }
}
