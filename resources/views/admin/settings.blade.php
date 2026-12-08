@extends('admin.layouts.admin')

@section('title', trans('review::admin.settings.title'))

@section('content')
    <form action="{{ route('review.admin.settings.save') }}" method="POST">
        @csrf

        <div class="card shadow mb-4">
            <div class="card-body">
                <h2 class="h5 card-title">{{ trans('review::admin.settings.display.title') }}</h2>

                <div class="mb-3">
                    <label class="form-label" for="perPageInput">{{ trans('review::admin.settings.display.per-page') }}</label>
                    <input type="number" class="form-control @error('per-page') is-invalid @enderror" id="perPageInput"
                           name="per-page" min="1" max="100" value="{{ old('per-page', $perPage) }}" required>

                    @error('per-page')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input" id="displayImported" name="display-imported" @checked($displayImported)>
                    <label class="form-check-label" for="displayImported">{{ trans('review::admin.settings.display.imported') }}</label>
                </div>

                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="averageImported" name="average-imported" @checked($averageImported)>
                    <label class="form-check-label" for="averageImported">{{ trans('review::admin.settings.display.average') }}</label>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <h2 class="h5 card-title">{{ trans('review::admin.settings.limits.title') }}</h2>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="maxReviewsInput">{{ trans('review::admin.settings.limits.max-reviews') }}</label>
                        <input type="number" class="form-control @error('max-reviews') is-invalid @enderror" id="maxReviewsInput"
                               name="max-reviews" min="0" max="1000" value="{{ old('max-reviews', $maxReviews) }}" required>
                        <div class="form-text">{{ trans('review::admin.settings.limits.max-reviews-info') }}</div>

                        @error('max-reviews')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="cooldownDaysInput">{{ trans('review::admin.settings.limits.cooldown') }}</label>
                        <div class="input-group @error('cooldown-days') has-validation @enderror">
                            <input type="number" class="form-control @error('cooldown-days') is-invalid @enderror" id="cooldownDaysInput"
                                   name="cooldown-days" min="0" max="3650" value="{{ old('cooldown-days', $cooldownDays) }}" required>
                            <span class="input-group-text">{{ trans('review::admin.settings.limits.days') }}</span>

                            @error('cooldown-days')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-text">{{ trans('review::admin.settings.limits.cooldown-info') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
        </button>
    </form>
@endsection
