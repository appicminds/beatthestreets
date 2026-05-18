<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Results</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 13px;
            color: #1a1a2e;
            background: #fff;
        }

        .header {
            background: #1a1a2e;
            color: #fff;
            padding: 28px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header .logo {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .header .deck-name {
            font-size: 13px;
            opacity: 0.7;
        }

        .hero {
            background: linear-gradient(135deg, #6c63ff 0%, #3f3d56 100%);
            color: #fff;
            padding: 32px 36px;
        }

        .hero .blend-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .hero .blend-desc {
            font-size: 13px;
            line-height: 1.6;
            opacity: 0.9;
            max-width: 480px;
        }

        .archetype-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .section {
            padding: 24px 36px;
            border-bottom: 1px solid #f0f0f0;
        }

        .section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6c63ff;
            margin-bottom: 14px;
        }

        /* Scores bar chart */
        .scores-list {
            list-style: none;
        }

        .scores-list li {
            margin-bottom: 10px;
        }

        .score-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .score-label {
            width: 160px;
            font-size: 12px;
            flex-shrink: 0;
        }

        .score-bar-bg {
            flex: 1;
            height: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .score-bar-fill {
            height: 100%;
            background: #6c63ff;
            border-radius: 4px;
        }

        .score-pct {
            width: 34px;
            font-size: 11px;
            font-weight: 600;
            color: #6c63ff;
            text-align: right;
            flex-shrink: 0;
        }

        /* Traits / tags */
        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag {
            background: #f0f0ff;
            color: #6c63ff;
            border-radius: 12px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Bullets */
        .bullet-list {
            list-style: none;
            padding: 0;
        }

        .bullet-list li {
            padding: 4px 0 4px 16px;
            position: relative;
            font-size: 12px;
            line-height: 1.5;
        }

        .bullet-list li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #6c63ff;
            font-weight: 700;
        }

        /* Dimension explanations */
        .dim-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .dim-card {
            background: #f8f8ff;
            border-radius: 8px;
            padding: 12px;
        }

        .dim-card .dim-name {
            font-size: 11px;
            font-weight: 700;
            color: #6c63ff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .dim-card .dim-text {
            font-size: 11px;
            line-height: 1.5;
            color: #444;
        }

        /* Career suggestions */
        .career-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .career-item {
            background: #f8f8ff;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #3f3d56;
        }

        /* Summary */
        .summary-text {
            font-size: 13px;
            line-height: 1.7;
            color: #333;
        }

        /* Footer */
        .footer {
            background: #f8f8f8;
            padding: 16px 36px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <div class="logo">BeatStreet</div>
        <div class="deck-name">{{ $attempt->deck->title ?? 'Assessment Results' }}</div>
    </div>

    {{-- Hero --}}
    <div class="hero">
        @if ($result->archetype)
            <div class="archetype-badge">{{ $result->archetype->name }}</div>
        @endif
        <div class="blend-title">{{ $result->personality_blend_title ?? 'Your Results' }}</div>
        @if ($result->blend_description)
            <div class="blend-desc">{{ $result->blend_description }}</div>
        @endif
    </div>

    {{-- Summary --}}
    @if ($result->summary)
        <div class="section">
            <div class="section-title">Profile Summary</div>
            <div class="summary-text">{{ $result->summary }}</div>
        </div>
    @endif

    {{-- Dimension Scores --}}
    @if ($scores->count())
        <div class="section">
            <div class="section-title">Personality Breakdown</div>
            <ul class="scores-list">
                @foreach ($scores as $score)
                    <li>
                        <div class="score-row">
                            <span class="score-label">{{ ucwords(str_replace('_', ' ', $score->dimension)) }}</span>
                            <div class="score-bar-bg">
                                <div class="score-bar-fill" style="width: {{ round($score->normalized_score) }}%"></div>
                            </div>
                            <span class="score-pct">{{ round($score->normalized_score) }}%</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Benefit Tags --}}
    @if ($result->benefit_tags)
        <div class="section">
            <div class="section-title">Personality Traits</div>
            <div class="tag-list">
                @foreach ($result->benefit_tags as $tag)
                    <span class="tag">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Strengths & Growth Areas --}}
    @if ($result->strengths || $result->growth_areas)
        <div class="section">
            <div class="two-col">
                @if ($result->strengths)
                    <div>
                        <div class="section-title">Strengths</div>
                        <ul class="bullet-list">
                            @foreach ($result->strengths as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($result->growth_areas)
                    <div>
                        <div class="section-title">Growth Areas</div>
                        <ul class="bullet-list">
                            @foreach ($result->growth_areas as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Dimension Explanations --}}
    @if ($result->dimension_explanations)
        <div class="section">
            <div class="section-title">Dimension Insights</div>
            <div class="dim-grid">
                @foreach ($result->dimension_explanations as $dim => $explanation)
                    <div class="dim-card">
                        <div class="dim-name">{{ ucwords(str_replace('_', ' ', $dim)) }}</div>
                        <div class="dim-text">{{ $explanation }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Tools to Use --}}
    @if ($result->tools_to_use)
        <div class="section">
            <div class="section-title">Recommended Tools &amp; Strategies</div>
            <ul class="bullet-list">
                @foreach ($result->tools_to_use as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Career Suggestions --}}
    @if ($result->career_suggestions)
        <div class="section">
            <div class="section-title">Career Suggestions</div>
            <div class="career-grid">
                @foreach ($result->career_suggestions as $career)
                    <div class="career-item">{{ $career }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        Generated by BeatStreet &nbsp;|&nbsp; {{ now()->format('F j, Y') }}
        @if ($result->share_token)
            &nbsp;|&nbsp; Share: {{ url('/results/share/' . $result->share_token) }}
        @endif
    </div>

</body>

</html>
