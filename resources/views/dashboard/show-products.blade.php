
@extends('layouts.master')
@section@section('content')  <div class="tab-pane fade" id="browseProducts" role="tabpanel" aria-labelledby="browseProducts-tab" tabindex="0">
      <h3 class="mb-4 text-green">تصفح المنتجات</h3>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x180" class="card-img-top" alt="منتج 1" />
            <div class="card-body">
              <h5 class="card-title">سماعة لاسلكية</h5>
              <p class="card-text">وصف مختصر للمنتج</p>
              <span class="badge bg-success">متوفر</span>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x180" class="card-img-top" alt="منتج 2" />
            <div class="card-body">
              <h5 class="card-title">هاتف ذكي</h5>
              <p class="card-text">وصف مختصر للمنتج</p>
              <span class="badge bg-success">متوفر</span>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection
