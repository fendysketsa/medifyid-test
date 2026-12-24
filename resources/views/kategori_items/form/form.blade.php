<form method="POST" action="{{url('kategori-items/form/' . $method . '/' . ($item->id ?? ''))}}">
    @csrf

    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required @if($method == 'edit') readonly @endif value="{{old('kode', $item->kode ?? '')}}">
    </div>

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required value="{{old('nama', $item->nama ?? '')}}">
    </div>

    @if($errors->any())
    <div class="alert alert-danger mt-2">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <button class="btn btn-primary mt-3">Submit</button>

</form>
