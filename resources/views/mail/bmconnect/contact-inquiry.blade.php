<x-mail::message>
# New website inquiry

A new message was sent through the Black Men Connect contact form.

<x-mail::table>
| | |
| :--- | :--- |
| **Name** | {{ $inquiry['name'] }} |
| **Email** | {{ $inquiry['email'] }} |
| **Phone** | {{ $inquiry['phone'] ?? 'Not provided' }} |
| **Area of interest** | {{ $inquiry['interest'] }} |
</x-mail::table>

**Message**

{{ $inquiry['message'] }}

Reply to this email to respond to {{ $inquiry['name'] }} directly.
</x-mail::message>
