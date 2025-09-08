
@extends('layouts.master')
@section('content')
<div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab" tabindex="0">
      <h3 class="mb-4">لوحة التحكم</h3>
      <div class="row g-4">
        <div class="col-md-3">
          <div class="card-box bg-purple">
            <h5>إجمالي المنتجات</h5>
            <h2>320</h2>
            <p>منتجات نشطة</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-box bg-blue">
            <h5>إجمالي الأرباح</h5>
            <h2>GH₵ 125,000</h2>
            <p>في الشهر الحالي</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-box bg-orange">
            <h5>الطلبات الجديدة</h5>
            <h2>85</h2>
            <p>خلال 7 أيام</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-box bg-green">
            <h5>المنتجات الأكثر مبيعًا</h5>
            <h2>45 منتج</h2>
            <p>تقرير شهري</p>
          </div>
        </div>
      </div>
    </div>
@endsection
