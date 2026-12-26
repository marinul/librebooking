<p>Rezervarea ta va începe în curând.</p>
<p><strong>Detaliile rezervării:</strong></p>
<p>
	<strong>Început:</strong> {formatdate date=$StartDate key=reservation_email}<br/>
	<strong>Sfârșit:</strong> {formatdate date=$EndDate key=reservation_email}<br/>
	<strong>Sală:</strong> {$ResourceName}<br/>
	<strong>Titlu:</strong> {$Title}<br/>
	<strong>Descriere:</strong> {$Description|nl2br}
</p>

<p>
	<a href="{$ScriptUrl}/{$ReservationUrl}">Vezi rezervarea</a> |
	<a href="{$ScriptUrl}/{$ICalUrl}">Adaugă în calendar</a> |
	<a href="{$ScriptUrl}">Log in {$AppTitle}</a>
</p>
