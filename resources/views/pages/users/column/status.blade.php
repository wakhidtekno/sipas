@if ($user->status == 'active')
    <span class="badge badge-success">
@elseif ($user->status == 'inactive')
    <span class="badge badge-warning">
@else
    <span class="badge badge-danger">
@endif
{{ $user->status }} </span>
