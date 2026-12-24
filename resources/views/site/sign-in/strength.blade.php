<div class="password-strength level-0" data-for="password" data-strength="{{ json_encode(array_map(fn ($text) => $site->pick($text), $site->get('signUpForm.passwordStrength')), JSON_UNESCAPED_UNICODE) }}" aria-live="polite">
    <i></i><i></i><i></i><i></i><span></span>
</div>
