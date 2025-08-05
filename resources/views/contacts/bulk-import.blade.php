@extends('layouts.app')

@section('title', 'Bulk Import Contacts')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Bulk Import Contacts</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('contacts.bulk-import.process') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="xml_file" class="form-label">XML File</label>
                        <input type="file" class="form-control @error('xml_file') is-invalid @enderror" 
                               id="xml_file" name="xml_file" accept=".xml" required>
                        @error('xml_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Select an XML file containing contacts data.</div>
                    </div>

                    <div class="alert alert-info">
                        <h6>Expected XML Format:</h6>
                        <pre><code>&lt;contacts&gt;
    &lt;contact&gt;
        &lt;name&gt;John Doe&lt;/name&gt;
        &lt;phone&gt;+1 234 567 8900&lt;/phone&gt;
    &lt;/contact&gt;
    &lt;contact&gt;
        &lt;name&gt;Jane Smith&lt;/name&gt;
        &lt;phone&gt;+1 234 567 8901&lt;/phone&gt;
    &lt;/contact&gt;
&lt;/contacts&gt;</code></pre>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Import Contacts</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection