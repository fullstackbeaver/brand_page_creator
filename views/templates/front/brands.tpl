{**
 * Template de la page Nos Marques
 *}

{extends file='page.tpl'}

{block name='page_title'}
    <h1>{l s='Nos Marques' mod='nosmarques'}</h1>
{/block}

{block name='page_content'}
<div id="nosmarques-page" class="nosmarques-container">
    
    {* Introduction *}
    <div class="nosmarques-intro">
        <p class="intro-text">
            {l s='Découvrez toutes les marques disponibles sur' mod='nosmarques'} 
            <strong>{$shop_name}</strong>.
            {l s='Cliquez sur une lettre pour naviguer directement vers les marques commençant par cette lettre.' mod='nosmarques'}
        </p>
        <p class="brands-count">
            {l s='Total:' mod='nosmarques'} <strong>{$brandsCount}</strong> {l s='marques' mod='nosmarques'}
        </p>
    </div>

    {* Sommaire avec ancres *}
    <nav class="nosmarques-toc" aria-label="{l s='Navigation rapide' mod='nosmarques'}">
        <div class="toc-letter-list">
            {foreach from=$toc key=letter item=data}
                <a href="#letter-{$letter}" class="toc-letter" title="{l s='Aller à' mod='nosmarques'} {$letter}">
                    {$letter}
                </a>
            {/foreach}
        </div>
    </nav>

    {* Liste des marques par lettre *}
    <div class="nosmarques-brands-list">
        {foreach from=$toc key=letter item=data}
            <section id="letter-{$letter}" class="brand-letter-section">
                <h2 class="letter-heading">
                    <span class="letter-badge">{$letter}</span>
                </h2>
                
                <div class="brands-grid">
                    {foreach from=$data.brands item=brand}
                        <article class="brand-card" id="brand-{$brand.anchor}">
                            <div class="brand-header">
                                <h3 class="brand-name">
                                    <a href="{$brand.link}" title="{l s='Voir les produits' mod='nosmarques'} {$brand.name}">
                                        {$brand.name}
                                    </a>
                                </h3>
                            </div>
                            
                            {* Logo de la marque *}
                            {if isset($brands[$brand.id].logo_url) && $brands[$brand.id].logo_url}
                                <div class="brand-logo">
                                    <a href="{$brand.link}">
                                        <img src="{$brands[$brand.id].logo_url}" 
                                             alt="{$brand.name}" 
                                             loading="lazy"
                                             width="150"
                                             height="80"/>
                                    </a>
                                </div>
                            {/if}
                            
                            {* Description courte *}
                            {if isset($brands[$brand.id].description_short) && $brands[$brand.id].description_short}
                                <div class="brand-description-short">
                                    {$brands[$brand.id].description_short}
                                </div>
                            {/if}
                            
                            {* Description complète *}
                            {if isset($brands[$brand.id].description) && $brands[$brand.id].description}
                                <div class="brand-description">
                                    {$brands[$brand.id].description}
                                </div>
                            {/if}
                            
                            <div class="brand-actions">
                                <a href="{$brand.link}" class="btn btn-primary">
                                    {l s='Voir les produits' mod='nosmarques'}
                                </a>
                            </div>
                        </article>
                    {/foreach}
                </div>
                
                <a href="#nosmarques-page" class="back-to-top" title="{l s='Retour au sommaire' mod='nosmarques'}">
                    ↑ {l s='Retour au sommaire' mod='nosmarques'}
                </a>
            </section>
        {/foreach}
    </div>

    {* Message si aucune marque *}
    {if empty($brands)}
        <div class="alert alert-info">
            <p>{l s='Aucune marque disponible pour le moment.' mod='nosmarques'}</p>
        </div>
    {/if}
</div>
{/block}

{block name='page_footer'}
    {* Pas de footer personnalisé *}
{/block}