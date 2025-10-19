@component('mail::message')
# New Comment on Your Post

Hi {{ $post->user->name }},

{{ $comment->user->name }} added a new comment on your post **"{{ $post->title }}"**:

> "{{ $comment->content }}"

@component('mail::button', ['url' => url('/posts/' . $post->id)])
View Post
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
