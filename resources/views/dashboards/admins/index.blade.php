@extends('dashboards.admins.layouts.admin-dash-layout')
@section('title','Dashboard')

@section('content')

<style>
    .care {max-width: 1020px; margin: auto; padding: clamp(20px,4vw,60px) 5%; color:#193f40}
    .care h1 {font-size:clamp(26px,4vw,40px);font-weight:700}
    .care a {display:grid;grid-template-columns: 64px 1fr auto; gap:14px; align-items:center; background:white; border-left:5px solid #237b76;padding:20px; margin:16px 0;color:inherit}
    .care a:hover,.care a:focus-visible {background:#ecf9f3; outline:2px solid #237b76}
    .care b {font-size:32px;text-align:center}
    .care strong {display:block;font-size:20px}
    @media(max-width:540px){.care a {grid-template-columns:32px 1fr auto;padding:12px}.care strong{font-size:17px}}
</style>
<main class="care">
    <h1>Pengelolaan penitipan anak</h1>
    <p>Pilih antrean atau daftar untuk melanjutkan.</p>
    <a href="{{ url('/admin/nanny') }}"><b>{{ $waiting }}</b><span><strong>Anak dalam antrean</strong>Tetapkan pengasuh untuk setiap anak.</span><span aria-hidden="true">→</span></a>
    <a href="{{ url('/admin/transaction') }}"><b>{{ $transactions }}</b><span><strong>Transaksi</strong>Periksa bukti dan status pembayaran.</span><span aria-hidden="true">→</span></a>
    <a href="{{ url('/admin/employee') }}"><b>{{ $employees }}</b><span><strong>Pegawai</strong>Kelola data pegawai dan pengasuh.</span><span aria-hidden="true">→</span></a>
</main>
@endsection
