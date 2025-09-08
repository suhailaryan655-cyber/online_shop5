<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تعديل البروفايل</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-card {
      background: #fff;
      border-radius: 20px;
      padding: 40px 30px;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .profile-card:hover {
      transform: translateY(-5px);
    }

    .profile-image-wrapper {
      position: relative;
      width: 130px;
      height: 130px;
      margin: 0 auto 30px auto;
    }
    .profile-image-wrapper img {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      border: 4px solid #fff;
      object-fit: cover;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: transform 0.3s ease;
    }
    .profile-image-wrapper:hover img {
      transform: scale(1.05);
    }
    .profile-image-wrapper input[type="file"] {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: pointer;
    }

    .form-label {
      font-weight: 600;
    }
    .form-control {
      border-radius: 12px;
      padding: 12px;
      font-size: 0.95rem;
    }

    .readonly-field {
      background-color: #f1f3f6;
      border-radius: 12px;
      padding: 12px;
      margin-bottom: 15px;
      color: #555;
    }

    .profile-footer {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }
    .btn-save {
      background: #6a82fb;
      color: #fff;
      border-radius: 50px;
      padding: 10px 30px;
      border: none;
      transition: background 0.3s ease;
    }
    .btn-save:hover {
      background: #3b49df;
    }
    .btn-cancel {
      background: transparent;
      border: 2px solid #6a82fb;
      border-radius: 50px;
      padding: 10px 30px;
      color: #6a82fb;
      transition: all 0.3s ease;
    }
    .btn-cancel:hover {
      background: #6a82fb;
      color: #fff;
    }
  </style>
</head>
<body>

<div class="profile-card">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
  <div class="profile-image-wrapper">
    <img src="https://via.placeholder.com/130" alt="صورة البروفايل" id="profilePreview">
    <input type="file" id="profileImage" accept="image/*">
  </div>


  <form action="{{ route('profile.update', Auth::user()->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- الاسم بعرض الكارد كامل --}}
    <div class="mb-3">
      <label class="form-label">الاسم </label>
      <input type="text" class="form-control" name="full_name" value="{{ Auth::user()->full_name }}" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" class="form-control" name="phone" value="{{ Auth::user()->phone ?? '' }}">
      </div>
    </div>

    {{-- النوع (الدور) من قاعدة البيانات --}}
    {{-- <div class="readonly-field">
      <i class="fa-solid fa-user-shield me-2"></i>الدور: {{ Auth::user()->role }}
    </div> --}}

    {{-- تاريخ الانضمام من قاعدة البيانات --}}
    <div class="readonly-field">
      <i class="fa-solid fa-calendar-days me-2"></i>
      تاريخ الانضمام: {{ Auth::user()->created_at->format('d M Y') }}
    </div>

    <div class="profile-footer">
      <a href="{{ route('profile.index') }}" class="btn btn-secondary">إلغاء</a>

      <button type="submit" class="btn btn-save">حفظ</button>
    </div>
  </form>
</div>

<script>
  const profileImageInput = document.getElementById('profileImage');
  const profilePreview = document.getElementById('profilePreview');

  profileImageInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        profilePreview.src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  });
</script>

</body>
</html>
