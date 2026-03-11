@extends('layouts.admin')

@section('header', 'Edit Labour')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Labour Details</h3>
            </div>
            <form action="{{ route('labours.update', $labour->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $labour->name) }}" required>
                                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone" value="{{ old('phone', $labour->phone) }}" required>
                                @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="aadhaar_number">Aadhaar Number</label>
                                <input type="text" name="aadhaar_number" class="form-control @error('aadhaar_number') is-invalid @enderror" id="aadhaar_number" value="{{ old('aadhaar_number', $labour->aadhaar_number) }}" required>
                                @error('aadhaar_number') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="labour_category_id">Labour Category</label>
                                <select name="labour_category_id" class="form-control @error('labour_category_id') is-invalid @enderror" id="labour_category_id" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('labour_category_id', $labour->labour_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('labour_category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select name="gender" class="form-control @error('gender') is-invalid @enderror" id="gender" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male" {{ old('gender', $labour->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $labour->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $labour->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="per_day_salary">Per Day Salary (Daily Wage)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>
                                    <input type="number" step="0.01" name="per_day_salary" class="form-control @error('per_day_salary') is-invalid @enderror" id="per_day_salary" value="{{ old('per_day_salary', $labour->per_day_salary) }}" required>
                                </div>
                                @error('per_day_salary') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="project_id">Project / Site Link</label>
                                <select name="project_id" class="form-control @error('project_id') is-invalid @enderror" id="project_id">
                                    <option value="">-- No Specific Site --</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id', $labour->project_id) == $project->id ? 'selected' : '' }}>{{ $project->name }} ({{ $project->location }})</option>
                                    @endforeach
                                </select>
                                @error('project_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address" rows="3" required>{{ old('address', $labour->address) }}</textarea>
                        @error('address') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="profile_photo">Profile Photo</label>
                                @if($labour->profile_photo)
                                    <div class="mb-2">
                                        <img src="{{ $labour->profile_photo }}" alt="Photo" class="img-thumbnail" style="height: 100px;">
                                    </div>
                                @endif
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" name="profile_photo" class="custom-file-input" id="profile_photo" accept="image/*">
                                        <label class="custom-file-label" for="profile_photo">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_proof">ID Proof (Aadhaar/Voter ID)</label>
                                @if($labour->id_proof)
                                    <div class="mb-2">
                                        <a href="{{ $labour->id_proof }}" target="_blank" class="btn btn-xs btn-info">View Current ID Proof</a>
                                    </div>
                                @endif
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" name="id_proof" class="custom-file-input" id="id_proof">
                                        <label class="custom-file-label" for="id_proof">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Labour</button>
                    <a href="{{ route('labours.index') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
});
</script>
@endsection
