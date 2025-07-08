@component('mail::message')
# New Comment Added

A new comment has been added by {{ $comment->user->name }}.

**Content:**

{{ $comment->content }}

@component('mail::button', ['url' => url()->to('/')])
View Project/Task
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
