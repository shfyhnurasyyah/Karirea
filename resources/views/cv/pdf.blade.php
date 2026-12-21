@php
  $feedback = is_array($cv->feedback_ai ?? null) ? $cv->feedback_ai : [];
  $result = is_array($feedback['cv'] ?? null) ? $feedback['cv'] : [];
  $contact = is_array($result['contact'] ?? null) ? $result['contact'] : [];
  $skills = is_array($result['skills'] ?? null) ? $result['skills'] : [];
  $hardSkills = is_array($skills['hard'] ?? null) ? $skills['hard'] : [];
  $softSkills = is_array($skills['soft'] ?? null) ? $skills['soft'] : [];
  $toolSkills = is_array($skills['tools'] ?? null) ? $skills['tools'] : [];
  $allSkills = array_values(array_filter(
      array_merge($hardSkills, $softSkills, $toolSkills),
      fn ($skill) => is_string($skill) && trim($skill) !== ''
  ));

  $settings = is_array($cv->pengaturan_tampilan ?? null) ? $cv->pengaturan_tampilan : [];
  $allowedColors = ['#1D4ED8', '#15803D', '#B91C1C', '#111827'];
  $accent = in_array($settings['tema_warna'] ?? '', $allowedColors, true)
      ? $settings['tema_warna']
      : '#1D4ED8';
  $template = strtolower($cv->template ?? 'klasik');
  $isModern = $template === 'modern';
  $isElegan = $template === 'elegan';
  $photoShape = ($settings['bentuk_foto'] ?? 'Lingkaran') === 'Kotak' ? '8px' : '9999px';

  $photoDataUri = null;
  if (
      ! empty($settings['sertakan_foto'])
      && is_string($cv->foto_path)
      && $cv->foto_path !== ''
      && \Illuminate\Support\Facades\Storage::disk('local')->exists($cv->foto_path)
  ) {
      $binary = \Illuminate\Support\Facades\Storage::disk('local')->get($cv->foto_path);
      $mime = \Illuminate\Support\Facades\Storage::disk('local')->mimeType($cv->foto_path) ?: 'image/jpeg';
      if (is_string($binary) && $binary !== '') {
          $photoDataUri = 'data:' . $mime . ';base64,' . base64_encode($binary);
      }
  }

  $contactItems = [];
  foreach (['location', 'email', 'phone'] as $field) {
      if (! empty($contact[$field]) && is_string($contact[$field])) {
          $contactItems[] = $contact[$field];
      }
  }
  if (is_array($contact['links'] ?? null)) {
      foreach ($contact['links'] as $link) {
          if (is_string($link) && trim($link) !== '') {
              $contactItems[] = trim($link);
          }
      }
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CV - {{ $result['name'] ?? $cv->target_posisi ?? 'KARIREA' }}</title>
  <style>
    @page {
      margin: {{ $isModern ? '16mm 18mm 18mm 18mm' : '18mm 18mm 18mm 18mm' }};
    }
    body {
      font-family: {{ $isElegan ? 'Georgia, "Times New Roman", serif' : '"DejaVu Sans", Helvetica, Arial, sans-serif' }};
      font-size: 10.5pt;
      line-height: 1.48;
      color: #1e293b;
      margin: 0;
      padding: 0;
    }
    .modern-bar {
      height: 6px;
      background-color: {{ $accent }};
      margin-bottom: 14px;
    }
    .header-table {
      width: 100%;
      border-collapse: collapse;
      border-bottom: 2px solid {{ $accent }};
      padding-bottom: 10px;
      margin-bottom: 14px;
    }
    .header-table td {
      vertical-align: top;
      padding-bottom: 10px;
    }
    .name {
      font-size: 20pt;
      font-weight: bold;
      color: {{ $accent }};
      margin: 0 0 3px 0;
      line-height: 1.2;
    }
    .headline {
      font-size: 11pt;
      font-weight: bold;
      color: #0f766e;
      margin: 0 0 6px 0;
    }
    .contact {
      font-size: 9pt;
      color: #475569;
      margin: 0;
    }
    .photo-cell {
      width: 72px;
      text-align: right;
    }
    .photo {
      width: 64px;
      height: 64px;
      object-fit: cover;
      border: 1px solid #cbd5e1;
      border-radius: {{ $photoShape }};
    }
    .section {
      margin-top: 13px;
    }
    .section-title {
      font-size: 9.5pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: {{ $accent }};
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 3px;
      margin: 0 0 7px 0;
      font-family: "DejaVu Sans", Helvetica, Arial, sans-serif;
    }
    .summary {
      margin: 0;
      color: #334155;
      font-size: 10pt;
    }
    .item {
      margin-bottom: 9px;
      page-break-inside: avoid;
    }
    .item-header {
      width: 100%;
      border-collapse: collapse;
    }
    .item-title {
      font-weight: bold;
      color: #0f172a;
      font-size: 10.5pt;
    }
    .item-period {
      text-align: right;
      color: #64748b;
      font-size: 9pt;
      white-space: nowrap;
    }
    .item-sub {
      color: #475569;
      font-size: 9.5pt;
      margin-top: 1px;
    }
    ul.bullets {
      margin: 4px 0 0 0;
      padding-left: 16px;
    }
    ul.bullets li {
      margin-bottom: 2.5px;
      color: #334155;
      font-size: 10pt;
    }
    .skills-wrap {
      margin-top: 4px;
    }
    .skill-badge {
      display: inline-block;
      background-color: #f1f5f9;
      border: 1px solid #cbd5e1;
      color: #0f172a;
      font-size: 9pt;
      padding: 2px 8px;
      border-radius: 4px;
      margin: 0 4px 4px 0;
      font-family: "DejaVu Sans", Helvetica, Arial, sans-serif;
    }
  </style>
</head>
<body>
  @if ($isModern)
    <div class="modern-bar"></div>
  @endif

  <table class="header-table">
    <tr>
      <td>
        <h1 class="name">{{ ! empty($result['name']) ? $result['name'] : 'Kandidat KARIREA' }}</h1>
        <p class="headline">{{ ! empty($result['headline']) ? $result['headline'] : ($cv->target_posisi ?: '') }}</p>
        @if (count($contactItems))
          <p class="contact">{{ implode(' · ', $contactItems) }}</p>
        @endif
      </td>
      @if ($photoDataUri)
        <td class="photo-cell">
          <img src="{{ $photoDataUri }}" alt="Foto profil" class="photo">
        </td>
      @endif
    </tr>
  </table>

  @if (! empty($result['summary']) && is_string($result['summary']))
    <div class="section">
      <h2 class="section-title">Ringkasan</h2>
      <p class="summary">{!! nl2br(e($result['summary'])) !!}</p>
    </div>
  @endif

  @if (is_array($result['experience'] ?? null) && count($result['experience']))
    <div class="section">
      <h2 class="section-title">Pengalaman</h2>
      @foreach ($result['experience'] as $experience)
        @continue(! is_array($experience))
        <div class="item">
          <table class="item-header">
            <tr>
              <td class="item-title">
                {{ $experience['role'] ?? '' }}{{ ! empty($experience['company']) ? ' · ' . $experience['company'] : '' }}
              </td>
              @if (! empty($experience['period']))
                <td class="item-period">{{ $experience['period'] }}</td>
              @endif
            </tr>
          </table>
          @if (is_array($experience['bullets'] ?? null) && count($experience['bullets']))
            <ul class="bullets">
              @foreach ($experience['bullets'] as $bullet)
                @if (is_string($bullet) && trim($bullet) !== '')
                  <li>{{ $bullet }}</li>
                @endif
              @endforeach
            </ul>
          @endif
        </div>
      @endforeach
    </div>
  @endif

  @if (is_array($result['education'] ?? null) && count($result['education']))
    <div class="section">
      <h2 class="section-title">Pendidikan</h2>
      @foreach ($result['education'] as $education)
        @continue(! is_array($education))
        <div class="item">
          <table class="item-header">
            <tr>
              <td class="item-title">{{ $education['school'] ?? '' }}</td>
              @if (! empty($education['period']))
                <td class="item-period">{{ $education['period'] }}</td>
              @endif
            </tr>
          </table>
          @if (! empty($education['degree']) || ! empty($education['notes']))
            <div class="item-sub">
              {{ $education['degree'] ?? '' }}{{ ! empty($education['notes']) ? ' · ' . $education['notes'] : '' }}
            </div>
          @endif
        </div>
      @endforeach
    </div>
  @endif

  @if (count($allSkills))
    <div class="section">
      <h2 class="section-title">Keahlian</h2>
      <div class="skills-wrap">
        @foreach ($allSkills as $skill)
          <span class="skill-badge">{{ $skill }}</span>
        @endforeach
      </div>
    </div>
  @endif

  @foreach (['certifications' => 'Sertifikasi', 'projects' => 'Proyek'] as $field => $heading)
    @if (is_array($result[$field] ?? null) && count($result[$field]))
      <div class="section">
        <h2 class="section-title">{{ $heading }}</h2>
        <ul class="bullets">
          @foreach ($result[$field] as $item)
            <li>{{ is_array($item) ? implode(' · ', array_filter($item, 'is_string')) : $item }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  @endforeach
</body>
</html>
