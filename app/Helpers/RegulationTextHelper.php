<?php

namespace App\Helpers;

use App\Models\RequirementText;

class RegulationTextHelper
{
    public static function translateTree(int $regulationId, int $sourceLanguageId, int $targetLanguageId)
    {
        $sourceNodes = RequirementText::where('regulation_id', $regulationId)
            ->where('language_id', $sourceLanguageId)
            ->whereNull('source_id') // originals only
            ->orderBy('parent_id')
            ->get();

        $idMap = [];

        foreach ($sourceNodes as $source) {
            $translated = new RequirementText([
                'regulation_id' => $source->regulation_id,
                'language_id' => $targetLanguageId,
                'source_id' => $source->id,
                'text' => '[TRANSLATE ME]',
                'reference' => $source->reference,
                'sort_order' => $source->sort_order,
            ]);

            if ($source->parent_id && isset($idMap[$source->parent_id])) {
                $translated->parent_id = $idMap[$source->parent_id];
            } else {
                $translated->parent_id = 0;
            }

            $translated->save();

            $idMap[$source->id] = $translated->id;
        }
    }
}
