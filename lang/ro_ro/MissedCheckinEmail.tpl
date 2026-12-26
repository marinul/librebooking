<p>Ai ratat un Check In</p>
<p><strong>Detaliile rezervării:</strong></p>
<p>
	<strong>Început:</strong> {formatdate date=$StartDate key=reservation_email}<br/>
	<strong>Sfârșit:</strong> {formatdate date=$EndDate key=reservation_email}<br/>
	<strong>Sală:</strong> {$ResourceName}<br/>
	<strong>Titlu:</strong> {$Title}<br/>
	<strong>Descriere:</strong> {$Description|nl2br}
</p>

{if $IsAutoRelease}
	<p>Dacă nu îți faci Check In, rezervarea va fi anulată la {formatdate date=$AutoReleaseTime key=reservation_email}</p>
{/if}

<p>
	<a href="{$ScriptUrl}/{$ReservationUrl}">Verifică rezervarea</a> |
	<a href="{$ScriptUrl}">Log in {$AppTitle}</a>
</p>
