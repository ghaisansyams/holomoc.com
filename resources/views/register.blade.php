@extends('templates.authentications')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center">
  <div class="col-12 col-md-6">
    <div class="title">
      <img src="{{ asset('pd.png') }}" alt="Logo">
      <h1>Registrasi</h1>
      <p>Silakan lengkapi data pendaftaran Anda untuk melanjutkan proses pemesanan paket berlangganan.</p>
    </div>
  </div>
</div>

@if(Session::get('success'))
  <div class="alert alert-important alert-primary" role="alert">
    {{ Session::get('success') }}
  </div>
@endif

@if(Session::get('error'))
  <div class="alert alert-important alert-danger" role="alert">
    {{ Session::get('error') }}
  </div>
@endif

<form method="POST" action="{{ route('post-register') }}">
  @csrf
  <div class="row g-4">
    <div class="col-12 col-md-6">
      <div class="pricing-card p-4">
        <h4 class="mb-3">Formulir Pendaftaran</h4>
        <div class="info mb-3">
          Data Anda akan digunakan hanya untuk keperluan aktivasi akun dan layanan pelanggan. Pastikan email dan nomor HP aktif karena detail pesanan dan instruksi pembayaran akan dikirim melalui email.
        </div>

          <input type="hidden" class="form-control" name="package_id" value="{{ $package->id }}" required>

          <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="" name="name" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="" name="email" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Nomor HP</label>
            <input type="text" class="form-control number @error('phone_number') is-invalid @enderror" id="" name="phone_number" required>
            @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="pricing-card p-4 d-flex flex-column h-100">
        <h4 class="mb-3">Rincian Paket & Pembayaran</h4>

        <div class="invoice-summary">
          <table class="table table-borderless mb-0">
            <tbody>
              <tr>
                <td><div class="fw-bold text-dark">Nama Paket</div></td>
                <td>{{ $package->name }}</td>
              </tr>
              <tr>
                <td><div class="fw-bold text-dark">Deskripsi</div></td>
                <td>{{ $package->description }}</td>
              </tr>
              <tr>
                <td><div class="fw-bold text-dark">Durasi</div></td>
                <td>{{ $package->duration_label }}</td>
              </tr>
              <tr>
                <td><div class="fw-bold text-dark">Fitur</div></td>
                <td>
                  <ul>
                    @foreach ($package->packageFeatures as $feature)
                      <li>
                        <i class="fa-solid fa-circle-check"></i> {{ $feature->name }}
                      </li>
                    @endforeach
                  </ul>
                </td>
              </tr>
            </tbody>
          </table>

          <hr>

          <table class="table table-borderless mb-0">
            <tbody>
              <tr>
                <td><div class="fw-bold text-dark">Harga Paket</div></td>
                <td>{{ $package->formatted_price }}</td>
              </tr>
              <tr>
                <td><div class="fw-bold text-dark">Diskon</div></td>
                <td>Rp 0</td>
              </tr>
            </tbody>
          </table>

          <div class="total-box">
            <span>Total Tagihan</span>
            <span>{{ $package->formatted_price }}</span>
          </div>

          <hr class="my-4">

          <h6 class="text-dark mb-3">Pilih Bank Tujuan Pembayaran</h6>
          <div class="d-flex flex-column gap-2">
            @foreach ($banks as $index => $bank)
              <label class="bank-radio-option">
                <input type="radio" name="bank_id" value="{{ $bank->id }}" {{ $index === 0 ? 'checked' : '' }} required>
                <div class="bank-radio-card">
                  <div class="indicator"></div>
                  <div>
                    <div class="fw-bold">{{ $bank->bank_name }}</div>
                    <div class="text-muted small">{{ $bank->bank_account_number }} - {{ $bank->bank_account_name }}</div>
                  </div>
                </div>
              </label>
            @endforeach
          </div>

          <div class="form-check mt-4">
            <input class="form-check-input border-dark" type="checkbox" id="agreeCheckbox">
            <label class="form-check-label">
              Saya menyetujui <span class="fw-bold text-dark">Syarat & Ketentuan</span>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-package w-100 mt-4" id="checkoutBtn" disabled>
          Buat Pesanan {{ $package->formatted_price }}
        </button>
      </div>
    </div>
  </div>
</form>
@endsection
@section('modal')
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Syarat & Ketentuan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere neque perferendis beatae sunt illo, numquam voluptate voluptatum iusto magni vel molestiae ratione dignissimos repellat, odio nobis magnam totam. Consequuntur accusamus, velit asperiores voluptas voluptates officiis alias, iste hic, enim praesentium dolorem perferendis. Explicabo, vitae optio enim et omnis ad natus numquam! Aliquid officiis eius quod iusto cumque corporis explicabo, laboriosam est tempora minus enim, aperiam unde suscipit non! Sequi enim, itaque velit, architecto perspiciatis labore vitae praesentium laborum quaerat non a voluptatum dolorum autem rerum numquam minima asperiores suscipit expedita eius illum nesciunt veritatis ducimus, porro illo! Quaerat saepe amet obcaecati reiciendis libero delectus culpa sint sapiente qui, impedit ab dignissimos provident dolorum perferendis expedita a non natus accusamus debitis eaque. Obcaecati earum deleniti recusandae ex dolorem odio sint nam. Tempore saepe ipsum minima adipisci distinctio sequi. Molestiae voluptas tempore, nihil reiciendis natus tenetur iure. Magnam, quidem quia! Doloremque, fugit. Recusandae aut et necessitatibus ratione omnis sapiente sint, aliquid dolores perferendis velit alias, porro incidunt ea tenetur quibusdam itaque soluta qui eveniet beatae, fuga voluptates inventore sequi! Minima tempora dolorum minus reprehenderit, suscipit dolorem eum quidem iusto. Voluptatem nulla harum minus maiores beatae iure facere! In excepturi ex, fugit, officiis eveniet necessitatibus iure eaque hic architecto fuga voluptate nemo, ratione porro delectus modi dolore! Veritatis voluptate minus et, ea architecto nisi excepturi itaque qui? Magni quaerat quis ipsa natus quidem nulla ipsum at amet maiores nihil saepe reprehenderit ratione, eum doloribus aperiam quod earum illo? Possimus, rem sunt ea aperiam rerum, architecto nisi placeat tempore magnam, facilis incidunt! Tempora ipsam nihil nesciunt ea, illum similique odio soluta totam, culpa officiis fugit dignissimos omnis quasi mollitia autem neque odit. Id quisquam nisi laudantium quod voluptate, asperiores suscipit possimus omnis laboriosam! Illo laboriosam natus nam officia perspiciatis tenetur atque enim dignissimos inventore in magni quas eius, dolores, nulla asperiores ex qui officiis. Aperiam porro voluptates, distinctio, qui vel praesentium excepturi architecto quae ullam voluptatum cumque eligendi nesciunt asperiores beatae consectetur assumenda, sed consequuntur ea possimus. Explicabo distinctio rerum dicta minus fuga laborum eaque ratione beatae, adipisci reiciendis molestiae reprehenderit impedit exercitationem, molestias obcaecati eligendi accusamus aperiam. Maxime, impedit? Quas eius minus unde doloremque dicta assumenda corrupti, quidem nulla quasi illum veniam fuga dolore atque ullam! Voluptatibus vero at enim eveniet officia unde nostrum facilis? Alias, a officia, eius expedita quas neque adipisci totam beatae dolor exercitationem distinctio laboriosam consequatur saepe, sunt esse assumenda optio? Sunt, voluptatum perferendis aut minima voluptate rem asperiores quae nesciunt, laborum sequi unde? Earum culpa corporis accusamus nemo eos impedit rem in sed commodi quos vero, itaque iusto, beatae deleniti consequuntur pariatur. Unde magnam veritatis fugit natus animi culpa nostrum impedit et neque delectus pariatur expedita, distinctio in odit, quos aspernatur vero laborum? Ipsum earum odio quo velit mollitia suscipit qui sapiente deserunt maiores autem dicta fuga neque asperiores cum odit, dolorum, numquam quia sit ab atque blanditiis? Iure, aut dolorum neque accusamus corrupti minus temporibus similique fugiat perspiciatis hic voluptatem, sapiente obcaecati quibusdam doloremque unde reprehenderit ad.</p>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn" id="tidakSetuju">Tidak Setuju</button>
        <button type="button" class="btn btn-primary" id="setuju">Setuju</button>
      </div>
    </div>
  </div>
</div>
  @endsection
  @push('scripts')
  <script>
    $(document).ready(function(){
      $('.number').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    });

    const checkbox = document.getElementById('agreeCheckbox');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const modal = new bootstrap.Modal(document.getElementById('modal'));
    let allowCheck = false;

    checkbox.addEventListener('change', function () {
      if (this.checked) {
        if (!allowCheck) {
          this.checked = false;
          modal.show();
        } else {
          checkoutBtn.disabled = false;
        }
      } else {
        allowCheck = false;
        checkoutBtn.disabled = true;
      }
    });

    document.getElementById('setuju').addEventListener('click', function () {
      allowCheck = true;
      checkbox.checked = true;
      checkoutBtn.disabled = false;
      modal.hide();
    });

    document.getElementById('tidakSetuju').addEventListener('click', function () {
      allowCheck = false;
      checkbox.checked = false;
      checkoutBtn.disabled = true;
      modal.hide();
    });
  </script>
  @endpush