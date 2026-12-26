<p>{$FullName},</p>

<p>Contul pentru {$AppTitle} a fost creat cu următoarele detalii:<br/>
e-Mail: {$EmailAddress}<br/>
Nume: {$FullName}<br/>
Telefon: {$Phone}<br/>
Organizație: {$Organization}<br/>
Poziție: {$Position}<br/>
Parolă temporară: {$Password|escape:'html'}<br/>
<br/>
Resetează parola cât mai repede din <strong>Contul meu</strong> > <strong>Schimbă parola</strong></p>
{if !empty($CreatedBy)}
	Creat de: {$CreatedBy}<br/>
{/if}

<a href="{$ScriptUrl}">Loghează-te pe portalul de rezervări aici</a>
