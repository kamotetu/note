<?php

namespace App\Repositories;

use App\Models\Paper;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Builder;

class PaperRepository extends Repository
{
    protected $model = Paper::class;

    public function createHtml(
        int $user_id,
        string $title,
        string $html_content,
        int $rank
    )
    {
        $paper = new $this->model;
        $paper->user_id = $user_id;
        $paper->title = $title;
        $paper->html = $html_content;
        $paper->rank = $rank;
        $paper->save();
        $paper->local_id = $paper->id;
        $paper->save();
        return $paper;
    }

    public function getMaxRank(): int
    {
        $rank = $this->model::query()
            ->max('rank');
        return $rank ? (int)$rank : 0;
    }

    public function findLatest(
        int $local_id
    )
    {
        return $this->model::query()
            ->where('local_id', '=', $local_id)
            ->orderByDesc('version')
            ->first();
    }

    public function updateHtml(
        Paper $paper,
        int $new_version,
        int $user_id,
        string $title,
        string $html_content
    ): Paper
    {
        $paper = $paper->replicate();
        $paper->title = $title;
        $paper->html = $html_content;
        $paper->version = $new_version;
        $paper->user_id = $user_id;
        $paper->save();
        return $paper;
    }
}