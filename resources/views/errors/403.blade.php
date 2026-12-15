@extends('errors.layout')

@section('kode', '403')
@section('judul', 'Akses ditolak')
@section('pesan', (isset($exception) && $exception->getMessage() && $exception->getMessage() !== 'Not Found' && $exception->getMessage() !== 'Forbidden') ? $exception->getMessage() : 'Kamu tidak memiliki izin untuk membuka halaman ini. Pastikan kamu masuk dengan akun yang benar.')
