{{-- EPS or bKash in Settings > Payment Gateways: app/Site/AddGatewayForms.php --}}
@use('App\Site\GatewaySettings')
@php($isBack = old('form') === $gateway) {{-- after a mistake in this form --}}
@php($chosen = $isBack ? old('mode', $settings['mode']) : $settings['mode'])
<form action="{{ route('admin.settings.gateways.update', $gateway) }}" method="POST" id="{{ $gateway }}-form" autocomplete="off">
    @csrf
    @method('PUT')
    <input type="hidden" name="form" value="{{ $gateway }}">
    <p class="text-muted">The checkout of the website uses these settings. A change is there after a few seconds.</p>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="enable-{{ $gateway }}" name="is_enabled" value="1" @checked($isBack ? old('is_enabled') : $settings['isOn'])>
            <label class="custom-control-label" for="enable-{{ $gateway }}">Students can pay with {{ $name }}</label>
        </div>
    </div>

    <div class="form-group">
        <label class="d-block">Which account takes the payments?</label>
        @foreach (GatewaySettings::MODES as $mode => $title)
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" class="custom-control-input" id="{{ $gateway }}-mode-{{ $mode }}" name="mode" value="{{ $mode }}" @checked($chosen === $mode)>
                <label class="custom-control-label" for="{{ $gateway }}-mode-{{ $mode }}">{{ $title }}</label>
            </div>
        @endforeach
        @if ($isBack && $errors->has('mode'))<small class="d-block text-danger mt-1">{{ $errors->first('mode') }}</small>@endif
    </div>

    @foreach (GatewaySettings::MODES as $mode => $title)
        <fieldset class="border rounded p-3 mb-3">
            <h6 class="mb-3">{{ $title }}
                @if ($settings['mode'] === $mode && $settings['isOn'])
                    <span class="badge badge-{{ $mode === 'live' ? 'success' : 'warning' }} ml-2">In use</span>
                @endif
            </h6>
            @foreach ($fields as $field => [$label, $isSecret])
                @php($saved = $settings['accounts'][$mode][$field] ?? '')
                <div class="form-group">
                    <label for="{{ $gateway }}-{{ $mode }}-{{ $field }}">{{ $label }}</label>
                    <input id="{{ $gateway }}-{{ $mode }}-{{ $field }}" name="gateway[{{ $mode }}][{{ $field }}]" class="form-control" maxlength="500"
                        @if ($isSecret) type="password" autocomplete="new-password" placeholder="{{ $saved === '' ? 'Not saved yet' : 'Saved. Leave it empty to keep it' }}"
                        @else type="text" autocomplete="off" value="{{ $isBack ? old("gateway.$mode.$field", $saved) : $saved }}" @endif>
                    @if ($isBack && $errors->has("gateway.$mode.$field"))<small class="text-danger">{{ $errors->first("gateway.$mode.$field") }}</small>@endif
                </div>
            @endforeach
            @if ($mode === 'sandbox')
                <div class="form-group">
                    <label for="{{ $gateway }}-testers">Who may test on the real website</label>
                    <textarea id="{{ $gateway }}-testers" name="testers" class="form-control" rows="2" style="height: 70px !important;" maxlength="2000" placeholder="name@example.com">{{ $isBack ? old('testers') : implode("\n", $settings['testers']) }}</textarea>
                    <small class="form-text text-muted">The email addresses of student accounts, one on each line. The sandbox takes no real money, so on the real
                        website only they see {{ $name }} while it is chosen. Everybody else sees cash.</small>
                    @if ($isBack && $errors->has('testers'))<small class="text-danger">{{ $errors->first('testers') }}</small>@endif
                </div>
            @endif
            <button type="submit" name="check" value="{{ $mode }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-plug"></i> Save and check the connection</button>
        </fieldset>
    @endforeach

    <div class="text-right">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
    </div>
</form>
