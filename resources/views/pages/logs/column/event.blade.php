@if ($item->event == 'created')
    <span class="badge badge-primary">
@elseif ($item->event == 'updated')
    <span class="badge badge-warning">
@elseif ($item->event == 'restored')
    <span class="badge badge-danger">
@else
    <span class="badge badge-danger">
@endif
{{ $item->event }} </span>
