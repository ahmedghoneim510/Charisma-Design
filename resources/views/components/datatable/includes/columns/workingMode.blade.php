<td class="text-center">
    @if ($active)
        <span class="badge badge-success text-white">{{__('working')}}</span>
    @else
        <span class="badge badge-danger text-white">{{__('not_working')}}</span>
    @endif
</td>
