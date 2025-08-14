@component('mail::message')
<p># Application For Permanent Residence Certificate</p>

<p>Hello {{$applicant_name}},<br> This is to inform you that your request for new certificate is an ongoing process. You will be notified soon about the status of your request. You can check your certificate status using the following tracking id.</p>

<p>Your Tracking ID : {{$tracking_id}}</p>
Thank you!<br>
{{ config('app.name') }}
@endcomponent
