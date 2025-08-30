@extends('layouts.app')
@section('title', 'Contact Confirmation')
@section('content')

<div class="container py-5">
    <h2>Thank You!</h2>
    <p>Your message has been successfully submitted. Here is what you sent:</p>

    <ul>
        <li><strong>Name:</strong> {{ $contact['name'] }}</li>
        <li><strong>Email:</strong> {{ $contact['email'] }}</li>
        <li><strong>Phone:</strong> {{ $contact['phone'] }}</li>
        <li><strong>Message:</strong> {{ $contact['message'] }}</li>
        @if(isset($contact['attachment']))
            <li><strong>Uploaded File:</strong> 
                <a href="{{ asset('storage/' . $contact['attachment']) }}" target="_blank">View File</a>
            </li>
        @endif
    </ul>

    <a href="{{ route('contact.form') }}" class="btn btn-primary">Go Back to Contact Form</a>
</div>

@endsection
