@extends('layout.app')

@section('content')
<div class="container">
    <h2>Available Letter Backups</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>File Name</th>
                <th>Size</th>
                <th>Last Modified</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($backups as $backup)
            <tr>
                <td>{{ basename($backup) }}</td>
                <td>{{ round(filesize($backup) / 1024, 2) }} KB</td>
                <td>{{ date('Y-m-d H:i:s', filemtime($backup)) }}</td>
                <td>
                    <a href="{{ asset('storage/letter_backups/'.basename($backup)) }}" class="btn btn-sm btn-primary">Download</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection