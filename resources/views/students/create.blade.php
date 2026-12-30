
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Student</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="student-form-page">

    <div class="student-form-container">

        <div class="form-header">
            <h2>Add New Student</h2>
            <p>Enter student information to register a new student.</p>
        </div>

        <div class="student-form-card">

            @if ($errors->any())
                <div class="form-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('students.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- Student Information -->
                <div class="form-section">

                    <h3>Student Information</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="first_name"
                                placeholder="Enter first name"
                                value="{{ old('first_name') }}">
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name"
                                placeholder="Enter last name"
                                value="{{ old('last_name') }}">
                        </div>

                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" @selected(old('gender') == 'Male')>Male</option>
                                <option value="Female" @selected(old('gender') == 'Female')>Female</option>
                                <option value="Other" @selected(old('gender') == 'Other')>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone"
                                placeholder="Enter phone number"
                                value="{{ old('phone') }}">
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email"
                                placeholder="Enter email address"
                                value="{{ old('email') }}">
                        </div>

                        <div class="form-group">
                            <label>Department</label>
                            <input type="text" name="department"
                                placeholder="Enter department"
                                value="{{ old('department') }}">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address"
                                placeholder="Enter address"
                                value="{{ old('address') }}">
                        </div>

                        <div class="form-group">
                            <label>Admission Date</label>
                            <input type="date" name="admission_date"
                                value="{{ old('admission_date') }}">
                        </div>

                    </div>
                </div>

                <!-- Guardian Information -->
                <div class="form-section">

                    <h3>Guardian Information</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="guardian[first_name]"
                                placeholder="Guardian first name"
                                value="{{ old('guardian.first_name') }}">
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="guardian[last_name]"
                                placeholder="Guardian last name"
                                value="{{ old('guardian.last_name') }}">
                        </div>

                        <div class="form-group">
                            <label>Relation</label>
                            <input type="text" name="guardian[relation]"
                                placeholder="Father / Mother"
                                value="{{ old('guardian.relation') }}">
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="guardian[phone]"
                                placeholder="Guardian phone"
                                value="{{ old('guardian.phone') }}">
                        </div>

                        <div class="form-group">
                            <label>Occupation</label>
                            <input type="text" name="guardian[occupation]"
                                placeholder="Guardian occupation"
                                value="{{ old('guardian.occupation') }}">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="guardian[address]"
                                placeholder="Guardian address"
                                value="{{ old('guardian.address') }}">
                        </div>

                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="form-section">

                    <h3>Emergency Contact</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Contact Name</label>
                            <input type="text" name="contact[name]"
                                placeholder="Contact person name"
                                value="{{ old('contact.name') }}">
                        </div>

                        <div class="form-group">
                            <label>Relation</label>
                            <input type="text" name="contact[relation]"
                                placeholder="Relation"
                                value="{{ old('contact.relation') }}">
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="contact[phone]"
                                placeholder="Emergency phone"
                                value="{{ old('contact.phone') }}">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="contact[address]"
                                placeholder="Contact address"
                                value="{{ old('contact.address') }}">
                        </div>

                    </div>
                </div>

                <!-- Photo Upload -->
                <div class="form-section">

                    <h3>Student Photo</h3>

                    <div class="upload-section">
                        <div class="form-group">
                            <label>Upload Photo (Maximum 2 MB)</label>
                            <input type="file" name="photo" accept="image/*">
                        </div>
                    </div>

                </div>

                <!-- Document Upload -->
                <div class="form-section">

                    <h3>Student Document</h3>

                    <div class="upload-section">

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Document Name</label>
                                <input type="text" name="document_name"
                                    placeholder="Enter document name"
                                    value="{{ old('document_name') }}">
                            </div>

                            <div class="form-group">
                                <label>Upload Document (Optional, Maximum 50 MB)</label>
                                <input type="file" name="document"
                                    accept=".pdf,.jpg,.jpeg,.png">
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Buttons -->
                <div class="form-actions">

                    <a href="{{ route('students.index') }}" class="back-btn">
                        Cancel
                    </a>

                    <button type="submit" class="save-btn">
                        Save Student
                    </button>

                </div>

            </form>

        </div>
    </div>

</body>
</html>
