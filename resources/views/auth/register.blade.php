@extends('layouts.guest')

@section('content')
<div class="w-full">
    <h2 class="text-2xl font-bold text-center text-[#1A1A2E] mb-1">
        Join verified attachments today
    </h2>
    <p class="text-center text-sm text-slate-500 mb-6">
        Students and companies, one trusted place
    </p>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-[#EF476F]/10 border border-[#EF476F]/30 text-[#EF476F] rounded-3xl">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" id="regForm">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-[#1A1A2E]">
                Full Name <span class="text-[#EF476F]">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                required class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#F0F4FF] focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
            @error('name')
                <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-[#1A1A2E]">
                Email <span class="text-[#EF476F]">*</span>
            </label>
            <input type="email" name="email" value="{{ old('email') }}"
                required class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#F0F4FF] focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
            @error('email')
                <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-[#1A1A2E]">
                Register As <span class="text-[#EF476F]">*</span>
            </label>
            <select name="role" id="role" required
                class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#F0F4FF] focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
                <option value="">-- Select Role --</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>
                    Student
                </option>
                <option value="company" {{ old('role') == 'company' ? 'selected' : '' }}>
                    Company
                </option>
            </select>
            @error('role')
                <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Student Fields: School and Course dropdowns only -->
        <div id="student-fields" class="hidden">
            <fieldset class="border border-[#06D6A0]/40 rounded-3xl p-4 mb-4 bg-[#06D6A0]/5">
                <legend class="font-semibold text-[#1A1A2E] px-2">
                    Student Details
                </legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            School <span class="text-[#EF476F]">*</span>
                        </label>
                        <select name="school" id="school"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#06D6A0]">
                            <option value="">-- Select School --</option>
                            @foreach($programmes as $school => $courses)
                                <option value="{{ $school }}"
                                    {{ old('school') == $school ? 'selected' : '' }}>
                                    {{ $school }}
                                </option>
                            @endforeach
                        </select>
                        @error('school')
                            <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            Course <span class="text-[#EF476F]">*</span>
                        </label>
                        <select name="course" id="course"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#06D6A0]">
                            <option value="">-- Select School First --</option>
                        </select>
                        @error('course')
                            <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>
        </div>

        <!-- Company Fields -->
        <div id="company-fields" class="hidden">
            <fieldset class="border border-[#4361EE]/40 rounded-3xl p-4 mb-4 bg-[#4361EE]/5">
                <legend class="font-semibold text-[#1A1A2E] px-2">
                    Company Details
                </legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            Company Name <span class="text-[#EF476F]">*</span>
                        </label>
                        <input type="text" name="company_name"
                            value="{{ old('company_name') }}"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
                        @error('company_name')
                            <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            Company Alias
                        </label>
                        <input type="text" name="alias" value="{{ old('alias') }}"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
                        @error('alias')
                            <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            Street / Road
                            <span class="text-slate-400 text-xs">(Optional)</span>
                        </label>
                        <input type="text" name="street" value="{{ old('street') }}"
                            placeholder="e.g. Kimathi Way"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#1A1A2E]">
                            Building
                            <span class="text-slate-400 text-xs">(Optional)</span>
                        </label>
                        <input type="text" name="building" value="{{ old('building') }}"
                            placeholder="e.g. Resource Centre"
                            class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-white focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
                    </div>
                </div>
            </fieldset>
        </div>

        <!-- Shared Location: County and Town for near you -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-[#1A1A2E]">
                    County
                </label>
                <select name="county_id" id="county"
                    class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#FFD166]/20 focus:outline-none focus:ring-2 focus:ring-[#FFD166]">
                    <option value="">-- Select County --</option>
                    @foreach($counties as $county)
                        <option value="{{ $county->id }}"
                            {{ old('county_id') == $county->id ? 'selected' : '' }}>
                            {{ $county->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1A1A2E]">
                    Town
                </label>
                <select name="town_id" id="town"
                    class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#FFD166]/20 focus:outline-none focus:ring-2 focus:ring-[#FFD166]">
                    <option value="">-- Select Town --</option>
                    @foreach($towns as $town)
                        <option value="{{ $town->id }}"
                            {{ old('town_id') == $town->id ? 'selected' : '' }}>
                            {{ $town->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-[#1A1A2E]">
                Password <span class="text-[#EF476F]">*</span>
            </label>
            <input type="password" name="password" required
                class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#F0F4FF] focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
            @error('password')
                <p class="text-[#EF476F] text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-[#1A1A2E]">
                Confirm Password <span class="text-[#EF476F]">*</span>
            </label>
            <input type="password" name="password_confirmation" required
                class="w-full mt-1 p-2 border border-slate-200 rounded-3xl bg-[#F0F4FF] focus:outline-none focus:ring-2 focus:ring-[#4361EE]">
        </div>

        <button type="submit"
            class="w-full bg-[#4361EE] text-white py-3 rounded-full hover:bg-[#1A1A2E] font-semibold transition-colors">
            Create My Account
        </button>

        <p class="text-center text-sm text-slate-500 mt-4">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#4361EE] font-semibold">
                Login here
            </a>
        </p>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var programmes = @json($programmes);
        var oldCourse = @json(old('course'));

        var roleSelect = document.getElementById('role');
        var studentFields = document.getElementById('student-fields');
        var companyFields = document.getElementById('company-fields');
        var schoolSelect = document.getElementById('school');
        var courseSelect = document.getElementById('course');
        var countySelect = document.getElementById('county');
        var townSelect = document.getElementById('town');

        function setDisabled(container, disabled) {
            container.querySelectorAll('input, select').forEach(function (el) {
                el.disabled = disabled;
            });
        }

        function toggleFields() {
            var role = roleSelect.value;
            studentFields.classList.add('hidden');
            companyFields.classList.add('hidden');
            setDisabled(studentFields, true);
            setDisabled(companyFields, true);

            if (role === 'student') {
                studentFields.classList.remove('hidden');
                setDisabled(studentFields, false);
            } else if (role === 'company') {
                companyFields.classList.remove('hidden');
                setDisabled(companyFields, false);
            }
        }

        function fillCourses(school, selected) {
            courseSelect.innerHTML = '<option value="">-- Select Course --</option>';
            if (!school || !programmes[school]) {
                courseSelect.innerHTML = '<option value="">-- Select School First --</option>';
                return;
            }
            programmes[school].forEach(function (course) {
                var opt = document.createElement('option');
                opt.value = course;
                opt.textContent = course;
                if (course === selected) {
                    opt.selected = true;
                }
                courseSelect.appendChild(opt);
            });
        }

        roleSelect.addEventListener('change', toggleFields);
        schoolSelect.addEventListener('change', function () {
            fillCourses(schoolSelect.value, null);
        });

        countySelect.addEventListener('change', function () {
            var countyId = countySelect.value;
            townSelect.innerHTML = '<option value="">-- Select Town --</option>';
            if (!countyId) {
                return;
            }
            fetch('/get-towns/' + countyId)
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    data.forEach(function (town) {
                        var opt = document.createElement('option');
                        opt.value = town.id;
                        opt.textContent = town.name;
                        townSelect.appendChild(opt);
                    });
                })
                .catch(function () {
                    console.log('Town fetch failed for county ' + countyId);
                });
        });

        fillCourses(schoolSelect.value, oldCourse);
        toggleFields();
    });
</script>
@endsection
