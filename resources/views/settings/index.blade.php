@extends('layouts.app')

@section('title', 'Settings')
@section('subtitle', 'Business identity, branding and financial defaults.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Settings</li>
@endsection

@section('actions')
    <button type="submit" form="settings-form" class="btn btn-accent btn-sm">
        <i class="bi bi-check2-circle me-1"></i> Save Settings
    </button>
@endsection

@section('content')
    <form id="settings-form" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-12 col-xl-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="chart-title mb-1">Brand identity</h2>
                        <p class="chart-subtitle mb-4">This information appears across the app and on printed documents.</p>

                        <div class="settings-logo-preview mb-3">
                            @if ($brandLogoUrl)
                                <img src="{{ $brandLogoUrl }}" alt="{{ config('gym.name') }}">
                            @else
                                <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="logo" class="form-label">Upload logo</label>
                            <input id="logo" type="file" name="logo" accept="image/*"
                                   class="form-control @error('logo') is-invalid @enderror">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">PNG, JPG, WEBP or SVG up to 2 MB.</div>
                        </div>

                        <div class="mb-3">
                            <label for="gym_logo" class="form-label">Logo URL</label>
                            <input id="gym_logo" type="url" name="gym_logo"
                                   value="{{ old('gym_logo', $settings['gym_logo'] ?? '') }}"
                                   class="form-control @error('gym_logo') is-invalid @enderror"
                                   placeholder="https://example.com/logo.png">
                            @error('gym_logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gym_name" class="form-label">Gym name</label>
                            <input id="gym_name" type="text" name="gym_name"
                                   value="{{ old('gym_name', $settings['gym_name'] ?? config('gym.name')) }}"
                                   class="form-control @error('gym_name') is-invalid @enderror" required>
                            @error('gym_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gym_about" class="form-label">About the gym</label>
                            <textarea id="gym_about" name="gym_about" rows="4"
                                      class="form-control @error('gym_about') is-invalid @enderror">{{ old('gym_about', $settings['gym_about'] ?? '') }}</textarea>
                            @error('gym_about')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label for="facebook_url" class="form-label">Facebook</label>
                                <input id="facebook_url" type="url" name="facebook_url"
                                       value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"
                                       class="form-control @error('facebook_url') is-invalid @enderror">
                                @error('facebook_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="instagram_url" class="form-label">Instagram</label>
                                <input id="instagram_url" type="url" name="instagram_url"
                                       value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"
                                       class="form-control @error('instagram_url') is-invalid @enderror">
                                @error('instagram_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-8">
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h2 class="chart-title mb-1">Contact details</h2>
                        <p class="chart-subtitle mb-4">Used in invoices, member cards and communications.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="gym_email" class="form-label">Email</label>
                                <input id="gym_email" type="email" name="gym_email"
                                       value="{{ old('gym_email', $settings['gym_email'] ?? '') }}"
                                       class="form-control @error('gym_email') is-invalid @enderror"
                                       placeholder="hello@gym.com">
                                @error('gym_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="gym_phone" class="form-label">Phone</label>
                                <input id="gym_phone" type="text" name="gym_phone"
                                       value="{{ old('gym_phone', $settings['gym_phone'] ?? '') }}"
                                       class="form-control @error('gym_phone') is-invalid @enderror">
                                @error('gym_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="gym_address" class="form-label">Address</label>
                                <textarea id="gym_address" name="gym_address" rows="2"
                                          class="form-control @error('gym_address') is-invalid @enderror">{{ old('gym_address', $settings['gym_address'] ?? '') }}</textarea>
                                @error('gym_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h2 class="chart-title mb-1">Financial defaults</h2>
                        <p class="chart-subtitle mb-4">Currency, tax and invoice numbering.</p>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="currency_code" class="form-label">Currency code</label>
                                <input id="currency_code" type="text" name="currency_code"
                                       value="{{ old('currency_code', $settings['currency_code'] ?? config('gym.currency')) }}"
                                       class="form-control @error('currency_code') is-invalid @enderror" required>
                                @error('currency_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="currency_symbol" class="form-label">Symbol</label>
                                <input id="currency_symbol" type="text" name="currency_symbol"
                                       value="{{ old('currency_symbol', $settings['currency_symbol'] ?? config('gym.currency_symbol')) }}"
                                       class="form-control @error('currency_symbol') is-invalid @enderror" required>
                                @error('currency_symbol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="tax_percentage" class="form-label">Tax percentage</label>
                                <input id="tax_percentage" type="number" name="tax_percentage" min="0" max="100" step="0.01"
                                       value="{{ old('tax_percentage', $settings['tax_percentage'] ?? config('gym.tax_percentage')) }}"
                                       class="form-control @error('tax_percentage') is-invalid @enderror">
                                @error('tax_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="invoice_prefix" class="form-label">Invoice prefix</label>
                                <input id="invoice_prefix" type="text" name="invoice_prefix"
                                       value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? config('gym.invoice_prefix')) }}"
                                       class="form-control @error('invoice_prefix') is-invalid @enderror" required>
                                @error('invoice_prefix')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <h2 class="chart-title mb-1">Operating hours</h2>
                        <p class="chart-subtitle mb-4">Shown to staff and used for daily operations.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="opening_time" class="form-label">Opening time</label>
                                <input id="opening_time" type="time" name="opening_time"
                                       value="{{ old('opening_time', $settings['opening_time'] ?? '06:00') }}"
                                       class="form-control @error('opening_time') is-invalid @enderror">
                                @error('opening_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="closing_time" class="form-label">Closing time</label>
                                <input id="closing_time" type="time" name="closing_time"
                                       value="{{ old('closing_time', $settings['closing_time'] ?? '23:00') }}"
                                       class="form-control @error('closing_time') is-invalid @enderror">
                                @error('closing_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check2-circle me-1"></i> Save Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
