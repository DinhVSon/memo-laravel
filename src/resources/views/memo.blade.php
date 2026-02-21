@extends('layouts.app')

@section('content')
<div class="h-100 bg-white">
    <div class="row h-100 m-0 p-0">
        <!-- 左側：メモ一覧エリア -->
        <div class="col-3 h-100 m-0 p-0 border-left border-right border-gray">
            <div class="left-memo-menu d-flex justify-content-between pt-2">
                <div class="pl-3 pt-2">
                    {{ $name }}さん、こんにちは。
                </div>
                <div class="pr-1">
                    <a href="{{ route('memo.add') }}" class="btn btn-success"><i class="fas fa-plus"></i></a>                    <a href="{{ route('login.index') }}" class="btn btn-dark"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="left-memo-title h3 pl-3 pt-3">
                メモリスト
            </div>
            <div class="px-3 pb-2">
                <input type="text" 
                    id="searchMemo"
                    class="form-control"
                    placeholder="🔍 メモ検索..."
                    autocomplete="off">
            </div>
            <div class="left-memo-list list-group-flush p-0" id="memoList">
                @include('memo.partials.memo_list')
            </div>
        </div>
        

        <!-- 右側：メモ編集エリア -->
        <!-- <div class="col-9 h-100">
            <form class="w-100 h-100" method="post">
                <input type="hidden" name="edit_id" value="" />
                <div id="memo-menu">
                    <button type="button" class="btn btn-danger" formaction=""><i class="fas fa-trash-alt"></i></button>
                    <button type="button" class="btn btn-success" formaction=""><i class="fas fa-save"></i></button>
                </div>
                <input type="text" id="memo-title" name="edit_title" placeholder="タイトルを入力する..." value="" />
                <textarea id="memo-content" name="edit_content" placeholder="内容を入力する..."></textarea>
            </form>
        </div> -->
        <div class="col-9 h-100">
            @if ($select_memo)
                <form class="w-100 h-100" method="post">
                    @csrf
                    <input type="hidden" name="edit_id" value="{{ $select_memo->id }}" />
                    <!-- <input type="text" name="edit_title" value="{{ $select_memo->title }}" />
                    <textarea name="edit_content">{{ $select_memo->content }}</textarea> -->

                    <div id="memo-menu">
                        <button type="submit" class="btn btn-danger" formaction="{{ route('memo.delete') }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <button type="submit" class="btn btn-success" formaction="{{ route('memo.update') }}">
                            <i class="fas fa-save"></i>
                        </button>
                    </div>

                    <input type="text" id="memo-title" name="edit_title"
                        placeholder="タイトルを入力する..."
                        value="{{ $select_memo->title }}" />

                    <textarea id="memo-content" name="edit_content"
                            placeholder="内容を入力する...">{{ $select_memo->content }}</textarea>
                </form>
            @else
                <div class="mt-3 alert alert-info">
                    <i class="fas fa-info-circle"></i>メモを新規作成するか選択してください。
                </div>
            @endif
        </div>
    </div>
</div>
<script>
let timer;

document.getElementById("searchMemo").addEventListener("keyup", function(){
    clearTimeout(timer);
    let keyword = this.value;

    timer = setTimeout(()=>{
        fetch(`/memo/search-ajax?keyword=${keyword}`)
        .then(res => res.text())
        .then(html => {
            document.getElementById("memoList").innerHTML = html;
        });
    },300);
});
</script>
@endsection


