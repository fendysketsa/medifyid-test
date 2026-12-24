<form method="POST" action="{{url('master-items/form/' . $method . '/' . ($item->id ?? ''))}}" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{old('nama', $item->nama ?? '')}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required value="{{old('harga_beli', $item->harga_beli ?? '')}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required value="{{old('laba', $item->laba ?? '')}}">
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group">
        <label>Foto</label>
        @if(!empty($item->foto))
        <div class="mb-2">
            <img src="{{$item->foto_url}}" alt="Foto item" style="width:120px;height:90px;object-fit:cover;">
        </div>
        @endif
        <input type="file" class="form-control" name="foto" accept="image/*">
        <small class="form-text text-muted">Format: JPG, PNG, GIF, WEBP. Maksimal 2 MB.</small>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        @php
            $selectedKategori = old('kategori_items', $item ? $item->kategoriItems->pluck('id')->toArray() : []);
        @endphp
        @forelse($kategori_items as $kategori)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="kategori_items[]" value="{{$kategori->id}}" id="kategori-{{$kategori->id}}"
                @if(in_array($kategori->id, $selectedKategori)) checked @endif>
            <label class="form-check-label" for="kategori-{{$kategori->id}}">
                {{$kategori->kode}} - {{$kategori->nama}}
            </label>
        </div>
        @empty
        <small class="form-text text-muted">Belum ada kategori. Tambahkan kategori terlebih dahulu.</small>
        @endforelse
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
