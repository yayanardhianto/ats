@extends('admin.master_layout')
@section('title', __('Test Package Details'))

@section('admin-content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Test Package Details') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                <div class="breadcrumb-item">{{ __('Test Package Details') }}</div>
            </div>
        </div>
        <div class="section-body">            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <h3 class="card-title">{{ __('Test Package Details') }}</h3>
                                <div>
                                    @if(checkAdminHasPermission('test.package.edit'))
                                        <a href="{{ route('admin.test-package.edit', $testPackage) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> {{ __('Edit') }}
                                        </a>
                                    @endif
                                    @if(checkAdminHasPermission('test.question.view'))
                                        <a href="{{ route('admin.test-question.index', ['package_id' => $testPackage->id]) }}" class="btn btn-primary">
                                            <i class="fas fa-question-circle"></i> {{ __('Manage Questions') }}
                                        </a>
                                    @endif
                                    @if(checkAdminHasPermission('test.package.edit'))
                                        <a href="{{ route('admin.test-package.add-question', $testPackage) }}" class="btn btn-success">
                                            <i class="fas fa-plus-circle"></i> {{ __('Add Existing Question') }}
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.test-package.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> {{ __('Back to Packages') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">{{ __('ID') }}:</th>
                                            <td>{{ $testPackage->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Package Name') }}:</th>
                                            <td>{{ $testPackage->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Category') }}:</th>
                                            <td>
                                                <span class="badge bg-secondary">{{ $testPackage->category->name }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Description') }}:</th>
                                            <td>{{ $testPackage->description ?: __('No description') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Duration') }}:</th>
                                            <td>{{ $testPackage->duration_formatted }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Total Questions') }}:</th>
                                            <td>{{ $testPackage->total_questions }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Passing Score') }}:</th>
                                            <td>{{ $testPackage->passing_score }}%</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Applicant Flow') }}:</th>
                                            <td>
                                                @if($testPackage->is_applicant_flow)
                                                    <div class="d-flex flex-column">
                                                        <span class="badge bg-primary mb-1">{{ __('Applicant Flow') }}</span>
                                                        @if($testPackage->is_screening_test)
                                                            <span class="badge bg-warning">{{ __('Screening Test') }}</span>
                                                        @else
                                                            <span class="badge bg-secondary">Order: {{ $testPackage->applicant_flow_order }}</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="badge bg-light text-dark">{{ __('General Test') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Status') }}:</th>
                                            <td>
                                                @if($testPackage->is_active)
                                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Created At') }}:</th>
                                            <td>{{ $testPackage->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Updated At') }}:</th>
                                            <td>{{ $testPackage->updated_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            @if($testPackage->questions->count() > 0)
                                <hr>
                                <h5>{{ __('Questions in this Package') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Order') }}</th>
                                                <th>{{ __('Question') }}</th>
                                                <th>{{ __('Type') }}</th>
                                                <th>{{ __('Points') }}</th>
                                                <th>{{ __('Options') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($testPackage->questions as $question)
                                                <tr>
                                                    <td>{{ $question->order }}</td>
                                                    <td>{{ Str::limit(strip_tags($question->question_text), 50) }}</td>
                                                    <td>
                                                        @if($question->isMultipleChoice())
                                                            <span class="badge bg-primary">{{ __('Multiple Choice') }}</span>
                                                        @elseif($question->isScale())
                                                            <span class="badge bg-info">{{ __('Scale') }}</span>
                                                        @elseif($question->isVideoRecord())
                                                            <span class="badge bg-success">{{ __('Video Record') }}</span>
                                                        @else
                                                            <span class="badge bg-warning">{{ __('Essay') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $question->points }}</td>
                                                    <td>{{ $question->options->count() }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            @if(checkAdminHasPermission('test.question.view'))
                                                                <a href="{{ route('admin.test-question.show', $question) }}" 
                                                                class="btn btn-sm btn-info">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif
                                                            @if(checkAdminHasPermission('test.package.edit'))
                                                                <form action="{{ route('admin.test-package.detach-question', [$testPackage, $question]) }}" 
                                                                    method="POST" class="d-inline"
                                                                    onsubmit="return confirm('{{ __('Are you sure you want to remove this question from the package?') }}')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> {{ __('No questions found in this package.') }}
                                    @if(checkAdminHasPermission('test.question.create'))
                                        <a href="{{ route('admin.test-question.create', ['package_id' => $testPackage->id]) }}" class="btn btn-sm btn-primary ms-2">
                                            <i class="fas fa-plus"></i> {{ __('Add Questions') }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
