@if($webPushAppId = onesignal_web_app_id())
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "{{ $webPushAppId }}",
                allowLocalhostAsSecureOrigin: true,
                serviceWorkerPath: "/OneSignalSDKWorker.js",
                serviceWorkerParam: { scope: "/" },
                notifyButton: {
                    enable: true,
                    position: 'bottom-right',
                },
                promptOptions: {
                    slidedown: {
                        prompts: [
                            {
                                type: "push",
                                autoPrompt: true,
                                text: {
                                    actionMessage: "We'd like to send you notifications for latest course updates and live classes.",
                                    acceptButton: "Allow",
                                    cancelButton: "No Thanks"
                                },
                                delay: {
                                    pageViews: 1,
                                    timeDelay: 0
                                }
                            }
                        ]
                    }
                }
            });

            // Automatically trigger the push prompt slidedown
            try {
                if (!OneSignal.User.PushSubscription.optedIn) {
                    await OneSignal.Slidedown.promptPush();
                }
            } catch (err) {
                console.debug('OneSignal slidedown prompt:', err);
            }

            @auth
                var authUserId = "{{ auth()->id() }}";
                try {
                    await OneSignal.login(authUserId);
                } catch (err) {
                    console.debug('OneSignal login:', err);
                }

                function syncWebPlayerId() {
                    try {
                        var pushSub = OneSignal.User.PushSubscription;
                        if (pushSub && pushSub.id) {
                            fetch("{{ route('user.web-device') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ player_id: pushSub.id })
                            }).catch(function(e) { console.debug('Web push sync error:', e); });
                        }
                    } catch (e) {
                        console.debug('Web push subscription lookup error:', e);
                    }
                }

                try {
                    OneSignal.User.PushSubscription.addEventListener("change", function() {
                        syncWebPlayerId();
                    });

                    // Sync if already subscribed
                    if (OneSignal.User.PushSubscription && OneSignal.User.PushSubscription.id) {
                        syncWebPlayerId();
                    }
                } catch (e) {
                    console.debug('OneSignal push event error:', e);
                }
            @endauth
        });
    </script>
@endif
