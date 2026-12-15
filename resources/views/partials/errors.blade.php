@if($errors->any())
    <div class="alert alert-gagal">
        <ul style="margin-left:18px">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif