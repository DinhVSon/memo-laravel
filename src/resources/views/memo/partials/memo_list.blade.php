@if ($memos->count() === 0)
    <div class="pl-3 pt-3 h5 text-info text-center">
        <i class="far fa-surprise"></i>メモがありません。
    </div>
@endif

@foreach ($memos as $memo)
<a href="{{ route('memo.select', ['id' => $memo->id]) }}"
   class="list-group-item list-group-item-action
   @if(isset($select_memo) && $select_memo && $select_memo->id == $memo->id) active @endif">

    <div class="d-flex w-100 justify-content-between">
        <h5 class="mb-1">{{ $memo->title }}</h5>
        <small>{{ date('Y/m/d H:i', strtotime($memo->updated_at)) }}</small>
    </div>

    <p class="mb-1">
        @if (mb_strlen($memo->content) <= 100)
            {{ $memo->content }}
        @else
            {{ mb_substr($memo->content, 0, 100) . "..." }}
        @endif
    </p>

</a>
@endforeach
