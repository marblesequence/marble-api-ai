@php
    $chatwootBaseUrl = rtrim((string) config('services.chatwoot.base_url', 'https://app.chatwoot.com'), '/');
    $chatwootToken = (string) config('services.chatwoot.website_token', '');
@endphp

@if ($chatwootToken !== '')
<script>
  window.chatwootSettings = {"position":"right","type":"standard","launcherTitle":""};
  (function(d,t) {
    var BASE_URL=@json($chatwootBaseUrl);
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: @json($chatwootToken),
        baseUrl: BASE_URL
      });
    };
  })(document,"script");
</script>
@endif
