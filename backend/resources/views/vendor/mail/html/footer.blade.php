<tr>
<td class="footer" align="center">
<a href="{{ config('app.url') }}" style="display:inline-block;text-decoration:none">
<img src="{{ asset('assets/email-logo.png') }}" width="140" height="33" alt="cucikarpet.co" style="display:block;width:140px;max-width:140px;height:auto;border:0;color:#FFFFFF;font-size:18px;font-weight:700">
</a>
<p class="footer-text">Kami ambil, cuci &amp; hantar balik karpet anda.</p>
<table align="center" cellpadding="0" cellspacing="0" role="presentation" style="margin:0 auto">
<tr>
<td class="footer-wa">
<a href="{{ route('whatsapp') }}" target="_blank" rel="noopener" class="footer-wa-link">WhatsApp {{ config('cucikarpet.whatsapp_display') }}</a>
</td>
</tr>
</table>
<p class="footer-links">
<a href="{{ config('app.url') }}#tempah">Tempah</a> &nbsp;·&nbsp; <a href="{{ route('track.form') }}">Semak order</a> &nbsp;·&nbsp; <a href="{{ config('app.url') }}">cucikarpet.co</a>
</p>
<p class="footer-copy">© {{ date('Y') }} cucikarpet.co</p>
</td>
</tr>
