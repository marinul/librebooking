<p><strong>Detalii rezervare:</strong></p>

<p>
	<strong>Început:</strong> {formatdate date=$StartDate key=reservation_email}<br/>
	<strong>Sfârșit:</strong> {formatdate date=$EndDate key=reservation_email}<br/>
	<strong>Titlu:</strong> {$Title}<br/>
	<strong>Organizație:</strong> {$UserOrganization}<br/>
	<strong>Descriere:</strong> {$Description|nl2br}
	{if $Attributes|default:array()|count > 0}
		<br/>
	    {foreach from=$Attributes item=attribute}
			<div>{control type="AttributeControl" attribute=$attribute readonly=true}</div>
	    {/foreach}
	{/if}
</p>

<p>
    {if $Resources|default:array()|count > 1}
        <strong>Resources ({$Resources|default:array()|count}):</strong> <br />
    {else}
        <strong>Resource:</strong>
    {/if}
    {foreach from=$Resources item=resource name=resourceLoop}
        <strong>{$resource.name|escape}</strong><br/>
        {if $resource.location}<strong>Locație:</strong> {$resource.location|escape}<br/>{/if}
        {if $resource.contact}<strong>Contact:</strong> {$resource.contact|escape}<br/>{/if}
        {if $resource.description}<strong>Descriere:</strong> {$resource.description|sanitize_rich_text|url2link|nl2br}<br/>{/if}
        {if $resource.resourceAdministrator}<strong>Administrator sală:</strong> {$resource.resourceAdministrator|escape}<br/>{/if}

        {if $resource.attributeRows|default:array()|count > 0}
            <strong>Detalii sală:</strong><br/>
            <table cellpadding="4" cellspacing="0" border="1" style="border-collapse: collapse; margin-top: 4px;">
                {foreach from=$resource.attributeRows item=row}
                    <tr>
                        <th scope="row" valign="top" style="text-align: left;"><strong>{$row.label|escape}</strong></th>
                        <td valign="top">{$row.displayValue|escape|nl2br}</td>
                    </tr>
                {/foreach}
            </table>
        {/if}

        {if $resource.image}
            <div class="resource-image"><img alt="{$resource.name|escape}" src="{$ScriptUrl}/{$resource.image|escape}"/></div>
        {/if}

        {if !$smarty.foreach.resourceLoop.last}<br/>{/if}
    {/foreach}
</p>

{if $RequiresApproval}
	<p><strong>* Rezervarea are nevoie de aprobare. Statusul va rămâne 'pending' până când cererea va fi aprobată. *</strong></p>
{/if}

{if $CheckInEnabled}
	<p>
	Cel puțin o resursă are nevoie de Check In si Check Out.
    {if $AutoReleaseMinutes != null}
		Rezervarea va fi anulată dacă nu faci Check In în {$AutoReleaseMinutes} minute după ora de început a rezervării.
    {/if}
	</p>
{/if}

{if count($RepeatRanges) gt 0}
    <br/>
    <strong>Rezervarea are recurență în urmatoarele zile: ({$RepeatRanges|default:array()|count}):</strong>
    <br/>
	{foreach from=$RepeatRanges item=date name=dates}
	    {formatdate date=$date->GetBegin()}
	    {if !$date->IsSameDate()} - {formatdate date=$date->GetEnd()}{/if}
	    <br/>
	{/foreach}
{/if}

{if $Participants|default:array()|count >0}
    <br />
    <strong>Participanți ({$Participants|default:array()|count + $ParticipatingGuests|default:array()|count}):</strong>
    <br />
    {foreach from=$Participants item=user}
        {$user->FullName()}
        <br/>
    {/foreach}
{/if}

{if $ParticipatingGuests|default:array()|count >0}
    {foreach from=$ParticipatingGuests item=email}
        {$email}
        <br/>
    {/foreach}
{/if}

{if $Invitees|default:array()|count >0}
    <br />
    <strong>Invitați ({$Invitees|default:array()|count + $InvitedGuests|default:array()|count}):</strong>
    <br />
    {foreach from=$Invitees item=user}
        {$user->FullName()}
        <br/>
    {/foreach}
{/if}

{if $InvitedGuests|default:array()|count >0}
    {foreach from=$InvitedGuests item=email}
        {$email}
        <br/>
    {/foreach}
{/if}

{if $Accessories|default:array()|count > 0}
    <br />
       <strong>Accesorii ({$Accessories|default:array()|count}):</strong>
       <br />
    {foreach from=$Accessories item=accessory}
        ({$accessory->QuantityReserved}) {$accessory->Name}
        <br/>
    {/foreach}
{/if}

{if $CreditsCurrent > 0}
	<br/>
	Rezervarea costă {$CreditsCurrent} credite.
    {if $CreditsCurrent != $CreditsTotal}
		Întreaga recurență de rezervări costă {$CreditsTotal} credite.
    {/if}
{/if}


{if !empty($CreatedBy)}
	<p><strong>Creat de:</strong> {$UserName}</p>
{/if}

{if !empty($ApprovedBy)}
    <p>Codul de intrare în sală este:<strong>{if $resource.notes}{$resource.notes|sanitize_rich_text|url2link|nl2br}{/if}</strong></p>
	<p><strong>Aprobat de:</strong> {$ApprovedBy}</p>
{/if}

<p><strong>Număr de referință:</strong> {$ReferenceNumber}</p>

{if !$Deleted}
	<a href="{$ScriptUrl}/{$ReservationUrl}">Verifică rezervarea</a>
	|
	<a href="{$ScriptUrl}/{$ICalUrl}">Adaugă în calendar</a>
	|
	<a href="{$GoogleCalendarUrl}" target="_blank" rel="nofollow">Adaugă în Google Calendar</a>
	|
{/if}
<a href="{$ScriptUrl}">Log in {$AppTitle}</a>
