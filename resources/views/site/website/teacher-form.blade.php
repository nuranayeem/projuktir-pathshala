@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => AdminLanguage::pick('ইনস্ট্রাক্টরের আবেদন ফর্ম', 'Instructor application form')])

@section('path')
    <div class="breadcrumb-item"><a href="{{ route('admin.instructors.pending') }}">{{ AdminLanguage::pick('অপেক্ষমাণ ইনস্ট্রাক্টর', 'Pending instructors') }}</a></div>
@endsection

@section('main-content')
    <form method="POST" action="{{ route('admin.instructor-form.update') }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <p class="site-note">{{ AdminLanguage::pick(
                'নতুন ইনস্ট্রাক্টর ইমেইল নিশ্চিত করার পর ড্যাশবোর্ডে এই ফর্মটি পান। আপনি অনুমোদন দিলে তাঁর ড্যাশবোর্ড খোলে।',
                'A new instructor finds this form in the dashboard after confirming the email address. The dashboard opens when you approve.',
            ) }}</p>
            <div class="form-group">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="isOn" name="isOn" value="1" @checked(old('_token') ? old('isOn') : $settings['isOn'])>
                    <label class="custom-control-label" for="isOn">{{ AdminLanguage::pick('ফর্ম চালু', 'Form is on') }}</label>
                </div>
                <small class="form-text text-muted">{{ AdminLanguage::pick('বন্ধ থাকলে শুধু "আবেদন যাচাই হচ্ছে" নোটিশ দেখাবে।', 'When it is off there is only the notice "under review".') }}</small>
            </div>
            <div class="form-group">
                <label>{{ AdminLanguage::pick('ফর্মে যা চাওয়া হবে', 'What the form asks for') }}</label>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>{{ AdminLanguage::pick('পুরো নাম, ফোন, NID বা পাসপোর্ট, শর্তে সম্মতি', 'Full name, phone, NID or passport, agreement to the terms') }}</span>
                    <span class="text-muted">{{ AdminLanguage::pick('সব সময় লাগবে', 'Always required') }}</span>
                </div>
                @foreach (App\Site\TeacherForm::ITEMS as $key => [$english, $bangla])
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <label for="item_{{ $key }}" class="mb-0 mr-3 font-weight-normal">{{ AdminLanguage::pick($bangla, $english) }}</label>
                        <select id="item_{{ $key }}" name="items[{{ $key }}]" class="form-control" style="width: 170px; flex: none;">
                            @foreach (App\Site\TeacherForm::CHOICES as $choice => [$englishChoice, $banglaChoice])
                                <option value="{{ $choice }}" @selected(old("items.$key", $settings['items'][$key]) === $choice)>{{ AdminLanguage::pick($banglaChoice, $englishChoice) }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
            <div class="form-group mb-0">
                <label for="documents">{{ AdminLanguage::pick('আরও ডকুমেন্ট লাগলে', 'More required documents') }}</label>
                <textarea id="documents" name="documents" class="form-control" rows="3" style="height: 90px !important;" maxlength="1000">{{ old('documents', implode("\n", $settings['documents'])) }}</textarea>
                <small class="form-text text-muted">{{ AdminLanguage::pick(
                    "প্রতি লাইনে একটি নাম, যেমন শিক্ষাগত সনদ। সর্বোচ্চ {$most}টি।",
                    "One name on each line, for example Degree certificate. At most $most.",
                ) }}</small>
                @error('documents')<small class="site-problem">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="card-footer site-form-end">
            <a href="{{ route('admin.instructors.pending') }}" class="site-button">{{ AdminLanguage::pick('ফিরে যান', 'Back') }}</a>
            <button type="submit" class="site-button main">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
        </div>
    </form>
@endsection
