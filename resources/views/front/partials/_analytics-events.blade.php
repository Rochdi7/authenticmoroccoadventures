{{-- GA4 conversion events (added 2026-12-10, docs/seo.md). Needs the gtag() queue
     defined just above in the layout. Nothing visible.
     - generate_lead: after a reservation or contact form was accepted by the server
       (controllers flash 'lead_submitted'), so failed submissions are not counted.
     - whatsapp_click / phone_click / email_click: clicks on wa.me, tel: and mailto: links.
     Mark generate_lead and whatsapp_click as key events in GA4 Admin > Events. --}}
<script>
@if (session('lead_submitted'))
    gtag('event', 'generate_lead', { lead_type: @json(session('lead_submitted')), page_location: location.href });
@endif
    document.addEventListener('click', function (e) {
        var link = e.target.closest ? e.target.closest('a[href]') : null;
        if (!link) return;
        var href = link.getAttribute('href') || '';
        var name = href.indexOf('wa.me/') !== -1 || href.indexOf('api.whatsapp.com') !== -1 ? 'whatsapp_click'
            : href.indexOf('tel:') === 0 ? 'phone_click'
            : href.indexOf('mailto:') === 0 ? 'email_click' : null;
        if (name) gtag('event', name, { link_url: href, page_location: location.href, transport_type: 'beacon' });
    });
</script>
