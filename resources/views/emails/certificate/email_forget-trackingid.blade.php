@component('mail::message')
<p># Application For Permanent Residence Certificate</p>

<p>Hello {{$applicant_name}},<br> You've requested for your Tracking ID. You can check you certificate status via following tracking id. </p>

<p>Your Tracking ID : {{$tracking_id}}</p>
Thank you!<br>
{{ config('app.name') }}
@endcomponent
