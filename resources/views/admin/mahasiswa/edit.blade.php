@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Edit Mahasiswa</h2>

<form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow max-w-4xl">
    @csrf
    @method('PUT')

    <!-- ================= DATA PRIBADI ================= -->
    <h4 class="font-semibold mb-4">Data Pribadi</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block mb-1">NIM</label>
            <input type="text" name="nim"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('nim', $mahasiswa->nim) }}" required>
        </div>

        <div>
            <label class="block mb-1">NIK</label>
            <input type="text" name="nik"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('nik', $mahasiswa->nik) }}">
        </div>

        <div>
            <label class="block mb-1">Nama</label>
            <input type="text" name="nama"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('nama', $mahasiswa->nama) }}" required>
        </div>

        <div>
            <label class="block mb-1">Prodi</label>
            <select name="prodi" class="border rounded w-full px-3 py-2" required>
                @foreach($prodis as $prodi)
                    <option value="{{ $prodi }}"
                        {{ old('prodi', $mahasiswa->prodi) == $prodi ? 'selected' : '' }}>
                        {{ $prodi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Jenis Kelamin</label>
            <select name="jeniskelamin" class="border rounded w-full px-3 py-2" required>
                @foreach($genders as $gender)
                    <option value="{{ $gender }}"
                        {{ old('jeniskelamin', $mahasiswa->jeniskelamin) == $gender ? 'selected' : '' }}>
                        {{ $gender }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Agama</label>
            <select name="agama" class="border rounded w-full px-3 py-2" required>
                @foreach($agamAs as $agama)
                    <option value="{{ $agama }}"
                        {{ old('agama', $mahasiswa->agama) == $agama ? 'selected' : '' }}>
                        {{ $agama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Tempat Lahir</label>
            <input type="text" name="tempatlahir"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('tempatlahir', $mahasiswa->tempatlahir) }}" required>
        </div>

        <div>
            <label class="block mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggallahir"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('tanggallahir', $mahasiswa->tanggallahir) }}" required>
        </div>

        <div class="md:col-span-2">
            <label class="block mb-1">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="border rounded w-full px-3 py-2"
                      required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
        </div>

        <div>
            <label class="block mb-1">No HP</label>
            <input type="text" name="nohp"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('nohp', $mahasiswa->nohp) }}" required>
        </div>

        <div>
            <label class="block mb-1">Email</label>
            <input type="email" name="email"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('email', $mahasiswa->email) }}" required>
        </div>

        <!-- FOTO -->
        <div class="md:col-span-2">
            <label class="block mb-2">Foto Lama</label>
            @if($mahasiswa->foto)
                <img src="{{ asset('storage/'.$mahasiswa->foto) }}"
                     class="w-32 h-32 object-cover rounded mb-2 border">
            @else
                <p class="text-sm text-gray-500 mb-2">Belum ada foto</p>
            @endif

            <label class="block mb-1">Ganti Foto (Opsional)</label>
            <input type="file" name="foto"
                   class="border rounded w-full px-3 py-2"
                   accept="image/*">
        </div>
    </div>

    <!-- ================= DATA ORANG TUA ================= -->
    <h4 class="font-semibold mt-8 mb-4">Data Orang Tua</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block mb-1">Nama Ayah</label>
            <input type="text" name="namaayah"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('namaayah', $mahasiswa->namaayah) }}" required>
        </div>

        <div>
            <label class="block mb-1">Nama Ibu</label>
            <input type="text" name="namaibu"
                   class="border rounded w-full px-3 py-2"
                   value="{{ old('namaibu', $mahasiswa->namaibu) }}" required>
        </div>

        <div>
            <label class="block mb-1">Pekerjaan Ayah</label>
            <select name="pekerjaanayah" class="border rounded w-full px-3 py-2" required>
                @foreach(['PNS','Wiraswasta','Petani','Buruh','Nelayan','Tidak Bekerja'] as $item)
                    <option value="{{ $item }}"
                        {{ old('pekerjaanayah', $mahasiswa->pekerjaanayah) == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Pekerjaan Ibu</label>
            <select name="pekerjaanibu" class="border rounded w-full px-3 py-2" required>
                @foreach(['Ibu Rumah Tangga','PNS','Wiraswasta','Buruh','Tidak Bekerja'] as $item)
                    <option value="{{ $item }}"
                        {{ old('pekerjaanibu', $mahasiswa->pekerjaanibu) == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Penghasilan Ayah</label>
            <select name="penghasilanayah" class="border rounded w-full px-3 py-2" required>
                @foreach(['< 1.000.000','1.000.000 - 2.000.000','2.000.000 - 3.000.000','> 3.000.000'] as $item)
                    <option value="{{ $item }}"
                        {{ old('penghasilanayah', $mahasiswa->penghasilanayah) == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Penghasilan Ibu</label>
            <select name="penghasilanibu" class="border rounded w-full px-3 py-2" required>
                @foreach(['< 1.000.000','1.000.000 - 2.000.000','2.000.000 - 3.000.000','> 3.000.000'] as $item)
                    <option value="{{ $item }}"
                        {{ old('penghasilanibu', $mahasiswa->penghasilanibu) == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- BUTTON -->
    <div class="mt-6 flex gap-2">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Update
        </button>
        <a href="{{ route('admin.mahasiswa') }}"
           class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
            Kembali
        </a>
    </div>

</form>
@endsection
