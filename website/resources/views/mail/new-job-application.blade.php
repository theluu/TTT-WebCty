<x-mail::message>
# New job application

| | |
|---|---|
| **Name** | {{ $application->full_name }} |
| **Email** | {{ $application->email }} |
| **Position** | {{ $role }} |
| **CV attached in admin** | {{ $application->cv_path ? 'Yes' : 'No' }} |
@if($application->portfolio_url)| **Portfolio** | {{ $application->portfolio_url }} |
@endif

<x-mail::button :url="$url">
Review in admin
</x-mail::button>

For data-protection reasons the CV is only available in the admin panel.
</x-mail::message>
