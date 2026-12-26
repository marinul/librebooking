<p><strong>Detalii rezervare:</strong></p>

<p>
	<strong>Început:</strong> {formatdate date=$StartDate key=reservation_email}<br/>
	<strong>Sfârșit:</strong> {formatdate date=$EndDate key=reservation_email}<br/>
	<strong>Titlu:</strong> {$Title}<br/>
	<strong>Descriere:</strong> {$Description|nl2br}
    {if $Attributes|default:array()|count > 0}
	<br/>
    {foreach from=$Attributes item=attribute}
	<div>{control type="AttributeControl" attribute=$attribute readonly=true}</div>
    {/foreach}
{/if}
</p>

<p>
    {if $ResourceNames|default:array()|count > 1}
		<strong>Săli ({$ResourceNames|default:array()|count}):</strong>
		<br/>
        {foreach from=$ResourceNames item=resourceName}
            {$resourceName}
			<br/>
        {/foreach}
    {else}
		<strong>Sală:</strong>
        {$ResourceName}
		<br/>
    {/if}
</p>

{if $ResourceImage}
	<div class="resource-image"><img alt="{$ResourceName|escape}" src="{$ScriptUrl}/{$ResourceImage}"/></div>
{/if}

{if count($RepeatRanges) gt 0}
	<br/>
	<strong>Rezervarea are recurență ({$RepeatRanges|default:array()|count}) zile</strong>
	<br/>
    {foreach from=$RepeatRanges item=date name=dates}
        {formatdate date=$date->GetBegin()}
        {if !$date->IsSameDate()} - {formatdate date=$date->GetEnd()}{/if}
		<br/>
    {/foreach}
{/if}

<p>
    {if !empty($CreatedBy)}
		<strong>Șters de:</strong>
        {$CreatedBy}
		<br/>
		<strong>Motiv: {$DeleteReason|nl2br}</strong>
    {/if}
</p>

<p><strong>Număr comandă:</strong> {$ReferenceNumber}</p>

<a href="{$ScriptUrl}">Log in {$AppTitle}</a>
