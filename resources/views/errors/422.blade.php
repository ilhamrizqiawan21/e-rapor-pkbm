@extends('errors.layout')

@section('title', 'Proses tidak dapat dilanjutkan')
@section('message', $exception->getMessage() ?: 'Data yang dikirim tidak dapat diproses.')
@section('back', url()->previous())
