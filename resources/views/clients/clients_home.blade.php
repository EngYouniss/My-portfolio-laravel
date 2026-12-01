@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $displayName = trim((string) ($personalInfo?->name ?? '')) ?: 'Younis Tallan';
    $displayTitle = trim((string) ($personalInfo?->job_title ?? '')) ?: 'Full-Stack Software Engineer';

    $nameParts = preg_split('/\s+/', $displayName) ?: ['Y', 'T'];
    $monogram = strtoupper(substr($nameParts[0] ?? 'Y', 0, 1) . substr($nameParts[1] ?? ($nameParts[0] ?? 'T'), 0, 1));

    $locationParts = array_filter([
        trim((string) ($personalInfo?->city ?? '')),
        trim((string) ($personalInfo?->country ?? '')),
    ]);
    $locationLine = implode(', ', $locationParts);

    $portraitUrl = $personalInfo?->image ?: asset('clients/imgs/يونس.jpg');
    $hasCv = !empty($personalInfo?->cv) && Storage::exists($personalInfo->cv);

    // Dynamic social links from database (filter empty / placeholder links)
    $normalizeUrl = static function (?string $url): ?string {
        $url = trim((string) $url);
        if ($url === '' || $url === '#') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    };

    $socialLinks = array_values(array_filter([
        ($githubUrl = $normalizeUrl($personalInfo?->github_url)) ? ['label' => 'GitHub', 'short' => 'GH', 'url' => $githubUrl] : null,
        ($linkedinUrl = $normalizeUrl($personalInfo?->linkedin)) ? ['label' => 'LinkedIn', 'short' => 'IN', 'url' => $linkedinUrl] : null,
        ($xUrl = $normalizeUrl($personalInfo?->x_url)) ? ['label' => 'X / Twitter', 'short' => 'X', 'url' => $xUrl] : null,
    ]));

    // Organize dynamic database skills into engineering domains weighted by DB skill_priority
    $sortedSkills = $skills->sortBy(static function ($skill) {
        return is_numeric($skill->skill_priority) ? (int) $skill->skill_priority : 999;
    });

    $domainDefinitions = [
        'backend' => [
            'key' => 'backend',
            'short' => 'Backend',
            'title' => 'Backend Development',
            'note' => 'Server-side architecture, REST APIs, authentication, and domain modeling.',
            'pattern' => '/\b(laravel|php|dotnet|node|nodejs|python|java|spring|express|symfony|api|backend)\b|c#|\.net|asp\.net/i',
            'items' => [],
        ],
        'frontend' => [
            'key' => 'frontend',
            'short' => 'Frontend',
            'title' => 'Frontend Engineering',
            'note' => 'Responsive interfaces, component architecture, and modern browser engineering.',
            'pattern' => '/\b(angular|javascript|typescript|html|css|sass|scss|bootstrap|tailwind|vue|react|next|nextjs|frontend|ui)\b/i',
            'items' => [],
        ],
        'data' => [
            'key' => 'data',
            'short' => 'Databases',
            'title' => 'Databases & SQL',
            'note' => 'Relational schema design, query optimization, migrations, and data integrity.',
            'pattern' => '/\b(sql|mysql|postgres|postgresql|sqlite|mongo|mongodb|redis|database|oracle|mssql|eloquent)\b/i',
            'items' => [],
        ],
        'mobile' => [
            'key' => 'mobile',
            'short' => 'Mobile',
            'title' => 'Mobile Development',
            'note' => 'Cross-platform mobile clients and responsive application architecture.',
            'pattern' => '/\b(flutter|dart|android|ios|swift|kotlin|mobile)\b/i',
            'items' => [],
        ],
        'infra' => [
            'key' => 'infra',
            'short' => 'Infrastructure',
            'title' => 'Tools & Infrastructure',
            'note' => 'Containerized environments, source control, and reproducible deployments.',
            'pattern' => '/\b(docker|git|github|linux|nginx|aws|azure|ci|cd|devops|kubernetes)\b/i',
            'items' => [],
        ],
        'other' => [
            'key' => 'other',
            'short' => 'Engineering',
            'title' => 'Additional Technologies',
            'note' => 'Supporting tools and engineering capabilities across projects.',
            'pattern' => null,
            'items' => [],
        ],
    ];

    $allSkillNames = [];
    foreach ($sortedSkills as $skill) {
        $skillName = trim((string) $skill->skill_name);
        if ($skillName === '') {
            continue;
        }
        $allSkillNames[] = $skillName;
        $priorityNum = is_numeric($skill->skill_priority) ? (int) $skill->skill_priority : 99;
        $skillEntry = [
            'name' => $skillName,
            'primary' => $priorityNum <= 2,
        ];

        $matched = false;
        foreach ($domainDefinitions as $key => &$domain) {
            if ($domain['pattern'] && preg_match($domain['pattern'], $skillName)) {
                $domain['items'][] = $skillEntry;
                $matched = true;
                break;
            }
        }
        unset($domain);
        if (!$matched) {
            $domainDefinitions['other']['items'][] = $skillEntry;
        }
    }

    $skillGroups = array_values(array_filter($domainDefinitions, static fn ($d) => count($d['items']) > 0));

    // Normalize projects and extract unique filter categories
    $formatDate = static function (?string $date): ?string {
        if (empty($date)) {
            return null;
        }
        try {
            return Carbon::parse($date)->format('M Y');
        } catch (\Throwable $e) {
            return trim((string) $date);
        }
    };

    $formattedProjects = [];
    $categoryMap = [];

    foreach ($projectsInfo as $project) {
        $techList = array_values(array_filter(array_map(
            'trim',
            preg_split('/[,|]+/', (string) $project->project_technics) ?: []
        )));

        $rawFeatures = trim((string) $project->project_features);
        $featureList = [];
        if ($rawFeatures !== '') {
            $byLine = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawFeatures) ?: [])));
            $parsedFeatures = count($byLine) > 1
                ? $byLine
                : array_values(array_filter(array_map('trim', explode(',', $rawFeatures))));
            $featureList = array_map(static fn ($f) => ucfirst($f), $parsedFeatures);
        }

        $startFormatted = $formatDate($project->project_start_date);
        $endFormatted = $formatDate($project->project_end_date);
        $timeline = null;
        if ($startFormatted && $endFormatted) {
            $timeline = $startFormatted === $endFormatted ? $startFormatted : "{$startFormatted} — {$endFormatted}";
        } elseif ($startFormatted || $endFormatted) {
            $timeline = $startFormatted ?: $endFormatted;
        }

        $rawType = trim((string) $project->project_type);
        $typeLabel = $rawType !== '' ? Str::title($rawType) : 'Software System';
        $typeSlug = Str::slug($typeLabel) ?: 'software-system';
        $categoryMap[$typeSlug] = ['slug' => $typeSlug, 'label' => $typeLabel];

        $formattedProjects[] = [
            'name' => trim((string) $project->project_name) ?: 'Untitled Project',
            'description' => trim((string) $project->project_description),
            'type' => $typeLabel,
            'type_slug' => $typeSlug,
            'status' => trim((string) $project->project_status),
            'timeline' => $timeline,
            'technologies' => $techList,
            'features' => $featureList,
            'url' => $normalizeUrl($project->project_url),
            'github' => $normalizeUrl($project->project_github ?? null),
        ];
    }

    $projectCategories = array_values($categoryMap);

    $metaDescription = trim((string) ($personalInfo?->about_me ?? ''))
        ?: "{$displayName} — {$displayTitle} architecting full-stack applications across C# / .NET, Laravel, Angular, Flutter, and SQL.";
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#09090B">

    <title>{{ $displayName }} — {{ $displayTitle }}</title>
    <meta name="description" content="{{ Str::limit($metaDescription, 160) }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph Metadata --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $displayName }} — {{ $displayTitle }}">
    <meta property="og:description" content="{{ Str::limit($metaDescription, 160) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $portraitUrl }}">

    {{-- Modern Swiss Grotesque + Technical Monospace Typography --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Compiled Tailwind CSS + GSAP Portfolio Bundle --}}
    @vite(['resources/css/portfolio.css', 'resources/js/portfolio.js'])
</head>
<body class="bg-obsidian text-white antialiased selection:bg-blue-500/30 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[200] focus:px-4 focus:py-2 focus:rounded-md focus:bg-white focus:text-zinc-950 focus:text-sm focus:font-semibold">
        Skip to main content
    </a>

    @include('clients.partials.nav')

    <main id="main-content">
        @include('clients.partials.hero')
        @include('clients.partials.about')
        @include('clients.partials.expertise')
        @include('clients.partials.projects')
        @include('clients.partials.education')
        @include('clients.partials.contact')
    </main>

    @include('clients.partials.footer')
</body>
</html>
