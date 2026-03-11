@extends('layouts.admin')

@section('header', 'Theme Settings')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Customize Appearance</h3>
            </div>
            <form action="{{ route('theme.update') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="primary_color">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control" id="primary_color" value="{{ $settings->primary_color }}" required>
                        <small class="text-muted">This color will be applied to buttons, active menu items, and headers.</small>
                    </div>

                    <div class="form-group">
                        <label for="sidebar_color">Sidebar Theme</label>
                        <select name="sidebar_color" class="form-control" id="sidebar_color">
                            <option value="dark" {{ $settings->sidebar_color == 'dark' ? 'selected' : '' }}>Dark</option>
                            <option value="light" {{ $settings->sidebar_color == 'light' ? 'selected' : '' }}>Light</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="layout_mode">Layout Mode</label>
                        <select name="layout_mode" class="form-control" id="layout_mode">
                            <option value="light" {{ $settings->layout_mode == 'light' ? 'selected' : '' }}>Light Mode</option>
                            <option value="dark" {{ $settings->layout_mode == 'dark' ? 'selected' : '' }}>Dark Mode</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="font_size">Font Size</label>
                        <select name="font_size" class="form-control" id="font_size">
                            <option value="small" {{ $settings->font_size == 'small' ? 'selected' : '' }}>Small</option>
                            <option value="medium" {{ $settings->font_size == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="large" {{ $settings->font_size == 'large' ? 'selected' : '' }}>Large</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="font_family">Font Family</label>
                        <select name="font_family" class="form-control" id="font_family">
                            <option value="Source Sans Pro" {{ $settings->font_family == 'Source Sans Pro' ? 'selected' : '' }}>Source Sans Pro (Default)</option>
                            <option value="Roboto" {{ $settings->font_family == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                            <option value="Open Sans" {{ $settings->font_family == 'Open Sans' ? 'selected' : '' }}>Open Sans</option>
                            <option value="Inter" {{ $settings->font_family == 'Inter' ? 'selected' : '' }}>Inter</option>
                            <option value="Poppins" {{ $settings->font_family == 'Poppins' ? 'selected' : '' }}>Poppins</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Preview Information</h3>
            </div>
            <div class="card-body">
                <p>Changes saved here will be applied globally across the entire management system.</p>
                <ul>
                    <li><strong>Primary Color:</strong> Affects buttons and active nav links.</li>
                    <li><strong>Sidebar:</strong> Switch between Dark and Light sidebar styles.</li>
                    <li><strong>Layout:</strong> Toggle global dark/light appearance.</li>
                    <li><strong>Fonts:</strong> Customize typography for better readability.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
