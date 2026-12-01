<x-mail::message>
# New enquiry from the website

| | |
|---|---|
| **Name** | {{ $lead->full_name }} |
| **Email** | {{ $lead->email }} |
@if($lead->company)| **Company** | {{ $lead->company }} |
@endif
@if($lead->country)| **Country** | {{ $lead->country }} |
@endif
| **Service** | {{ $lead->service_interest ?? 'Not sure yet' }} |
@if($lead->technologies)| **Technologies** | {{ implode(', ', $lead->technologies) }} |
@endif
@if($lead->team_size)| **Team size** | {{ $lead->team_size }} |
@endif
@if($lead->timeline)| **Timeline** | {{ $lead->timeline }} |
@endif
| **Language** | {{ strtoupper($lead->locale) }} |

@if($lead->message)
**Project details**

{{ $lead->message }}
@endif

<x-mail::button :url="$url">
Open in admin
</x-mail::button>

Reply to this email to answer {{ $lead->full_name }} directly.
</x-mail::message>
