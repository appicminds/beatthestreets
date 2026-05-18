<?php

namespace App\Services\Scoring;

class LearningStyleScorer extends BaseScorer
{
    /** Dimensions: visual, auditory, reading_writing, kinesthetic */
    public const DIMENSIONS = ['visual', 'auditory', 'reading_writing', 'kinesthetic'];
}

