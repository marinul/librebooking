<p>{$To},</p>

<p>Un nou utilizator a fost înregistrat cu următoarele date:<br/>
Email: {$EmailAddress}<br/>
Nume: {$FullName}<br/>
Telefon: {$Phone}<br/>
Organizație: {$Organization}<br/>
Poziție: {$Position}</p>
{if !empty($CreatedBy)}
	Creat de: {$CreatedBy}
{/if}
