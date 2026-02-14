@extends('layouts.front-end.app')

@section('title',translate('FAQ'))

@section('content')

    <section class="faq-section py-3">
        <div class="container">

            <!-- Heading -->
            <h2 class="fw-bold text-start pt-5 mt-5">{{ translate('Frequently Asked Questions') }}</h2>
            <p class="text-start text-muted mb-5">
              {{ translate('Browse through our FAQs by category to quickly find the answers you need.') }}  
            </p>

            <div class="row">

                <!-- Left Column: Categories -->
                <div class="col-md-3 faq-sidebar">
                    <div class="card p-3 rounded-4 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-semibold text-primary mb-0">  {{ translate('Categories') }}  </h4>
                        </div>

                        <div class="nav flex-column" role="tablist">
                            @foreach($categories as $key => $category)
                            <button
                                class="nav-link my-account-side mb-3 w-100 text-start shadow-sm rounded-pill {{ $key == 0 ? 'active' : '' }}"
                                data-toggle="list"
                                data-target="#cat-{{ $category->id }}"
                                type="button"
                                role="tab">
                                {{ $category->name }}
                            </button>
                            @endforeach
                        </div>

                    </div>
                </div>

                <div class="col-md-9">
                    <div class="tab-content" id="faq-category-content">

                        @foreach($categories as $key => $category)
                        <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}"
                            id="cat-{{ $category->id }}"
                            role="tabpanel">

                            <div class="accordion" id="accordion-{{ $category->id }}">

                                @forelse($category->faqs as $index => $help)

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ $help->id }}">
                                        <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }} fw-semibold"
                                            type="button"
                                            data-toggle="collapse"
                                            data-target="#collapse-{{ $help->id }}">
                                            {{ $help->question }}
                                        </button>
                                    </h2>

                                    <div id="collapse-{{ $help->id }}"
                                        class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                        data-bs-parent="#accordion-{{ $category->id }}">
                                        <div class="accordion-body text-muted">
                                            {!! $help->answer !!}
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <!-- No Question Found -->
                                <div class="alert alert-light text-center border rounded-4 py-4">
                                    <i class="bi bi-info-circle fs-4 text-muted"></i>
                                    <p class="mb-0 mt-2 fw-semibold text-muted">
                                        {{ translate('No questions found in this category.') }}  
                                    </p>
                                </div>
                                @endforelse

                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>


            </div>
        </div>
    </section>
@endsection