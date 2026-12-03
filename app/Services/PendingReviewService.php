<?php

namespace App\Services;

use Illuminate\Support\Collection;

class PendingReviewService
{
    public function countForKelompok(iterable $kelompok): int
    {
        $total = 0;

        foreach ($kelompok as $item) {
            $total += $this->countStatusCollection($item->proposal ?? collect(), $this->proposalPendingStatuses());
            $total += $this->countStatusCollection($item->logbookMilestone ?? collect(), $this->logbookPendingStatuses());
            $total += $this->countStatusCollection($item->pengumpulanMilestone ?? collect(), $this->submissionPendingStatuses());
        }

        return $total;
    }

    public function countForKelas(Collection $kelompok): int
    {
        return $this->countForKelompok($kelompok);
    }

    private function countStatusCollection(Collection $items, array $pendingStatuses): int
    {
        return $items->filter(function ($item) use ($pendingStatuses): bool {
            $status = mb_strtolower(trim((string) ($item->status ?? '')));

            return in_array($status, $pendingStatuses, true);
        })->count();
    }

    private function proposalPendingStatuses(): array
    {
        return ['', 'diajukan', 'menunggu', 'menunggu-review', 'menunggu review', 'menunggu_review'];
    }

    private function logbookPendingStatuses(): array
    {
        return ['', 'diajukan', 'menunggu', 'menunggu-review', 'menunggu review', 'menunggu_review'];
    }

    private function submissionPendingStatuses(): array
    {
        return ['', 'diajukan', 'menunggu', 'menunggu-review', 'menunggu review', 'menunggu_review'];
    }
}
