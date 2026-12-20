<x-app-layout>
    @php($privacyOnly = $privacyOnly ?? false)
    <x-slot name="header">
        <x-header2>{{ $privacyOnly ? 'Privacy policy' : 'Impressum' }}</x-header2>
    </x-slot>

    <div class="py-6">
        @unless ($privacyOnly)
            <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
                <div class="app-surface overflow-hidden p-4 sm:p-6">
                    <x-header2>Impressum</x-header2>
                    <div class="my-2">
                        <img src="{{ asset('images/impressum-contact-protected.png') }}" alt=" Information" width="180" data-protected>
                    </div>

                    <x-header2>Kontakt</x-header2>
                    <div class="my-2">
                        <img src="{{ asset('images/impressum-mail-protected.png') }}" alt="Mail Contact Information"
                            width="200" data-protected>
                    </div>

                    <p>Quelle: <a class="font-medium text-c-primary underline underline-offset-4 hover:text-c-text"
                            href="https://www.e-recht24.de">e-recht24.de</a></p>
                </div>
            </div>
        @endunless

        @if ($privacyOnly)
            <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
                <div class="app-surface overflow-hidden p-4 sm:p-6">
                <p><a class="underline hover:no-underline" href="#privacy-policy">(English version below)</a></p>
                <x-header2>Datenschutz&shy;erkl&auml;rung</x-header2>
                <h2 class="my-2 text-xl font-semibold">1. Datenschutz auf einen Blick</h2>
                <h3 class="my-2 text-lg font-semibold">Allgemeine Hinweise</h3>
                <p>Die folgenden Hinweise geben einen einfachen &Uuml;berblick dar&uuml;ber, was mit Ihren
                    personenbezogenen Daten passiert, wenn Sie diese Website besuchen. Personenbezogene Daten sind
                    alle Daten, mit denen Sie pers&ouml;nlich identifiziert werden k&ouml;nnen. Ausf&uuml;hrliche
                    Informationen zum Thema Datenschutz entnehmen Sie unserer unter diesem Text aufgef&uuml;hrten
                    Datenschutzerkl&auml;rung.</p>
                <h3>Datenerfassung auf dieser Website</h3>
                <h4 class="my-2 text-base font-semibold">Wer ist verantwortlich f&uuml;r die Datenerfassung auf
                    dieser Website?</h4>
                <p>Die Datenverarbeitung auf dieser Website erfolgt durch den Websitebetreiber. Dessen Kontaktdaten
                    k&ouml;nnen Sie dem Abschnitt &bdquo;Hinweis zur Verantwortlichen Stelle&ldquo; in dieser
                    Datenschutzerkl&auml;rung entnehmen.</p>
                <h4 class="my-2 text-base font-semibold">Wie erfassen wir Ihre Daten?</h4>
                <p>Ihre Daten werden zum einen dadurch erhoben, dass Sie uns diese mitteilen. Hierbei kann es sich
                    z.&nbsp;B. um Daten handeln, die Sie in ein Kontaktformular eingeben.</p>
                <p>Andere Daten werden automatisch oder nach Ihrer Einwilligung beim Besuch der Website durch unsere
                    IT-Systeme erfasst. Das sind vor allem technische Daten (z.&nbsp;B. Internetbrowser,
                    Betriebssystem oder Uhrzeit des Seitenaufrufs). Die Erfassung dieser Daten erfolgt automatisch,
                    sobald Sie diese Website betreten.</p>
                <h4 class="my-2 text-base font-semibold">Wof&uuml;r nutzen wir Ihre Daten?</h4>
                <p>Ein Teil der Daten wird erhoben, um eine fehlerfreie Bereitstellung der Website zu
                    gew&auml;hrleisten. Andere Daten k&ouml;nnen zur Analyse Ihres Nutzerverhaltens verwendet
                    werden.</p>
                <h4 class="my-2 text-base font-semibold">Welche Rechte haben Sie bez&uuml;glich Ihrer Daten?</h4>
                <p>Sie haben jederzeit das Recht, unentgeltlich Auskunft &uuml;ber Herkunft, Empf&auml;nger und
                    Zweck Ihrer gespeicherten personenbezogenen Daten zu erhalten. Sie haben au&szlig;erdem ein
                    Recht, die Berichtigung oder L&ouml;schung dieser Daten zu verlangen. Wenn Sie eine Einwilligung
                    zur Datenverarbeitung erteilt haben, k&ouml;nnen Sie diese Einwilligung jederzeit f&uuml;r die
                    Zukunft widerrufen. Au&szlig;erdem haben Sie das Recht, unter bestimmten Umst&auml;nden die
                    Einschr&auml;nkung der Verarbeitung Ihrer personenbezogenen Daten zu verlangen. Des Weiteren
                    steht Ihnen ein Beschwerderecht bei der zust&auml;ndigen Aufsichtsbeh&ouml;rde zu.</p>
                <p>Hierzu sowie zu weiteren Fragen zum Thema Datenschutz k&ouml;nnen Sie sich jederzeit an uns
                    wenden.</p>
                <h2 class="my-2 text-xl font-semibold">2. Hosting</h2>
                <p>Wir hosten die Inhalte unserer Website bei folgendem Anbieter:</p>
                <h3 class="my-2 text-lg font-semibold">Externes Hosting</h3>
                <p>Diese Website wird extern gehostet. Die personenbezogenen Daten, die auf dieser Website erfasst
                    werden, werden auf den Servern des Hosters / der Hoster gespeichert. Hierbei kann es sich
                    v.&nbsp;a. um IP-Adressen, Kontaktanfragen, Meta- und Kommunikationsdaten, Vertragsdaten,
                    Kontaktdaten, Namen, Websitezugriffe und sonstige Daten, die &uuml;ber eine Website generiert
                    werden, handeln.</p>
                <p>Das externe Hosting erfolgt zum Zwecke der Vertragserf&uuml;llung gegen&uuml;ber unseren
                    potenziellen und bestehenden Kunden (Art. 6 Abs. 1 lit. b DSGVO) und im Interesse einer
                    sicheren, schnellen und effizienten Bereitstellung unseres Online-Angebots durch einen
                    professionellen Anbieter (Art. 6 Abs. 1 lit. f DSGVO). Sofern eine entsprechende Einwilligung
                    abgefragt wurde, erfolgt die Verarbeitung ausschlie&szlig;lich auf Grundlage von Art. 6 Abs. 1
                    lit. a DSGVO und &sect; 25 Abs. 1 TDDDG, soweit die Einwilligung die Speicherung von Cookies
                    oder den Zugriff auf Informationen im Endger&auml;t des Nutzers (z.&nbsp;B.
                    Device-Fingerprinting) im Sinne des TDDDG umfasst. Die Einwilligung ist jederzeit widerrufbar.
                </p>
                <p>Unser(e) Hoster wird bzw. werden Ihre Daten nur insoweit verarbeiten, wie dies zur Erf&uuml;llung
                    seiner Leistungspflichten erforderlich ist und unsere Weisungen in Bezug auf diese Daten
                    befolgen.</p>
                <p>Wir setzen folgende(n) Hoster ein:</p>
                <p>TrafficPlex GmbH<br />
                    Konsul-Smidt-Str. 90<br />
                    28217 Bremen, Deutschland</p>
                <h4 class="my-2 text-base font-semibold">Auftragsverarbeitung</h4>
                <p>Wir haben einen Vertrag &uuml;ber Auftragsverarbeitung (AVV) zur Nutzung des oben genannten
                    Dienstes geschlossen. Hierbei handelt es sich um einen datenschutzrechtlich vorgeschriebenen
                    Vertrag, der gew&auml;hrleistet, dass dieser die personenbezogenen Daten unserer Websitebesucher
                    nur nach unseren Weisungen und unter Einhaltung der DSGVO verarbeitet.</p>
                <h2 class="my-2 text-xl font-semibold">3. Allgemeine Hinweise und Pflicht&shy;informationen</h2>
                <h3 class="my-2 text-lg font-semibold">Datenschutz</h3>
                <p>Die Betreiber dieser Seiten nehmen den Schutz Ihrer pers&ouml;nlichen Daten sehr ernst. Wir
                    behandeln Ihre personenbezogenen Daten vertraulich und entsprechend den gesetzlichen
                    Datenschutzvorschriften sowie dieser Datenschutzerkl&auml;rung.</p>
                <p>Wenn Sie diese Website benutzen, werden verschiedene personenbezogene Daten erhoben.
                    Personenbezogene Daten sind Daten, mit denen Sie pers&ouml;nlich identifiziert werden
                    k&ouml;nnen. Die vorliegende Datenschutzerkl&auml;rung erl&auml;utert, welche Daten wir erheben
                    und wof&uuml;r wir sie nutzen. Sie erl&auml;utert auch, wie und zu welchem Zweck das geschieht.
                </p>
                <p>Wir weisen darauf hin, dass die Daten&uuml;bertragung im Internet (z.&nbsp;B. bei der
                    Kommunikation per E-Mail) Sicherheitsl&uuml;cken aufweisen kann. Ein l&uuml;ckenloser Schutz der
                    Daten vor dem Zugriff durch Dritte ist nicht m&ouml;glich.</p>
                <h3 class="my-2 text-lg font-semibold">Hinweis zur verantwortlichen Stelle</h3>
                <p>Die verantwortliche Stelle f&uuml;r die Datenverarbeitung auf dieser Website ist:</p>
                <div class="my-2">
                    <img src="{{ asset('images/impressum-contact-protected.png') }}" alt=" Information"
                        width="180" data-protected>
                </div>
                Kontakt:
                <div class="my-2">
                    <img src="{{ asset('images/impressum-mail-protected.png') }}" alt=" Information" width="200" data-protected>
                </div>
                <p>Verantwortliche Stelle ist die nat&uuml;rliche oder juristische Person, die allein oder gemeinsam
                    mit anderen &uuml;ber die Zwecke und Mittel der Verarbeitung von personenbezogenen Daten
                    (z.&nbsp;B. Namen, E-Mail-Adressen o. &Auml;.) entscheidet.</p>

                <h3 class="my-2 text-lg font-semibold">Speicherdauer</h3>
                <p>Soweit innerhalb dieser Datenschutzerkl&auml;rung keine speziellere Speicherdauer genannt wurde,
                    verbleiben Ihre personenbezogenen Daten bei uns, bis der Zweck f&uuml;r die Datenverarbeitung
                    entf&auml;llt. Wenn Sie ein berechtigtes L&ouml;schersuchen geltend machen oder eine
                    Einwilligung zur Datenverarbeitung widerrufen, werden Ihre Daten gel&ouml;scht, sofern wir keine
                    anderen rechtlich zul&auml;ssigen Gr&uuml;nde f&uuml;r die Speicherung Ihrer personenbezogenen
                    Daten haben (z.&nbsp;B. steuer- oder handelsrechtliche Aufbewahrungsfristen); im letztgenannten
                    Fall erfolgt die L&ouml;schung nach Fortfall dieser Gr&uuml;nde.</p>
                <h3 class="my-2 text-lg font-semibold">Allgemeine Hinweise zu den Rechtsgrundlagen der
                    Datenverarbeitung auf dieser Website</h3>
                <p>Sofern Sie in die Datenverarbeitung eingewilligt haben, verarbeiten wir Ihre personenbezogenen
                    Daten auf Grundlage von Art. 6 Abs. 1 lit. a DSGVO bzw. Art. 9 Abs. 2 lit. a DSGVO, sofern
                    besondere Datenkategorien nach Art. 9 Abs. 1 DSGVO verarbeitet werden. Im Falle einer
                    ausdr&uuml;cklichen Einwilligung in die &Uuml;bertragung personenbezogener Daten in Drittstaaten
                    erfolgt die Datenverarbeitung au&szlig;erdem auf Grundlage von Art. 49 Abs. 1 lit. a DSGVO.
                    Sofern Sie in die Speicherung von Cookies oder in den Zugriff auf Informationen in Ihr
                    Endger&auml;t (z.&nbsp;B. via Device-Fingerprinting) eingewilligt haben, erfolgt die
                    Datenverarbeitung zus&auml;tzlich auf Grundlage von &sect; 25 Abs. 1 TDDDG. Die Einwilligung ist
                    jederzeit widerrufbar. Sind Ihre Daten zur Vertragserf&uuml;llung oder zur Durchf&uuml;hrung
                    vorvertraglicher Ma&szlig;nahmen erforderlich, verarbeiten wir Ihre Daten auf Grundlage des Art.
                    6 Abs. 1 lit. b DSGVO. Des Weiteren verarbeiten wir Ihre Daten, sofern diese zur Erf&uuml;llung
                    einer rechtlichen Verpflichtung erforderlich sind auf Grundlage von Art. 6 Abs. 1 lit. c DSGVO.
                    Die Datenverarbeitung kann ferner auf Grundlage unseres berechtigten Interesses nach Art. 6 Abs.
                    1 lit. f DSGVO erfolgen. &Uuml;ber die jeweils im Einzelfall einschl&auml;gigen Rechtsgrundlagen
                    wird in den folgenden Abs&auml;tzen dieser Datenschutzerkl&auml;rung informiert.</p>
                <h3 class="my-2 text-lg font-semibold">Empfänger von personenbezogenen Daten</h3>
                <p>Im Rahmen unserer Gesch&auml;ftst&auml;tigkeit arbeiten wir mit verschiedenen externen Stellen
                    zusammen. Dabei ist teilweise auch eine &Uuml;bermittlung von personenbezogenen Daten an diese
                    externen Stellen erforderlich. Wir geben personenbezogene Daten nur dann an externe Stellen
                    weiter, wenn dies im Rahmen einer Vertragserf&uuml;llung erforderlich ist, wenn wir gesetzlich
                    hierzu verpflichtet sind (z.&nbsp;B. Weitergabe von Daten an Steuerbeh&ouml;rden), wenn wir ein
                    berechtigtes Interesse nach Art. 6 Abs. 1 lit. f DSGVO an der Weitergabe haben oder wenn eine
                    sonstige Rechtsgrundlage die Datenweitergabe erlaubt. Beim Einsatz von Auftragsverarbeitern
                    geben wir personenbezogene Daten unserer Kunden nur auf Grundlage eines g&uuml;ltigen Vertrags
                    &uuml;ber Auftragsverarbeitung weiter. Im Falle einer gemeinsamen Verarbeitung wird ein Vertrag
                    &uuml;ber gemeinsame Verarbeitung geschlossen.</p>
                <h3 class="my-2 text-lg font-semibold">Widerruf Ihrer Einwilligung zur Datenverarbeitung</h3>
                <p>Viele Datenverarbeitungsvorg&auml;nge sind nur mit Ihrer ausdr&uuml;cklichen Einwilligung
                    m&ouml;glich. Sie k&ouml;nnen eine bereits erteilte Einwilligung jederzeit widerrufen. Die
                    Rechtm&auml;&szlig;igkeit der bis zum Widerruf erfolgten Datenverarbeitung bleibt vom Widerruf
                    unber&uuml;hrt.</p>
                <h3 class="my-2 text-lg font-semibold">Widerspruchsrecht gegen die Datenerhebung in besonderen
                    F&auml;llen sowie gegen Direktwerbung
                    (Art. 21 DSGVO)</h3>
                <p>WENN DIE DATENVERARBEITUNG AUF GRUNDLAGE VON ART. 6 ABS. 1 LIT. E ODER F DSGVO ERFOLGT, HABEN SIE
                    JEDERZEIT DAS RECHT, AUS GR&Uuml;NDEN, DIE SICH AUS IHRER BESONDEREN SITUATION ERGEBEN, GEGEN
                    DIE VERARBEITUNG IHRER PERSONENBEZOGENEN DATEN WIDERSPRUCH EINZULEGEN; DIES GILT AUCH F&Uuml;R
                    EIN AUF DIESE BESTIMMUNGEN GEST&Uuml;TZTES PROFILING. DIE JEWEILIGE RECHTSGRUNDLAGE, AUF DENEN
                    EINE VERARBEITUNG BERUHT, ENTNEHMEN SIE DIESER DATENSCHUTZERKL&Auml;RUNG. WENN SIE WIDERSPRUCH
                    EINLEGEN, WERDEN WIR IHRE BETROFFENEN PERSONENBEZOGENEN DATEN NICHT MEHR VERARBEITEN, ES SEI
                    DENN, WIR K&Ouml;NNEN ZWINGENDE SCHUTZW&Uuml;RDIGE GR&Uuml;NDE F&Uuml;R DIE VERARBEITUNG
                    NACHWEISEN, DIE IHRE INTERESSEN, RECHTE UND FREIHEITEN &Uuml;BERWIEGEN ODER DIE VERARBEITUNG
                    DIENT DER GELTENDMACHUNG, AUS&Uuml;BUNG ODER VERTEIDIGUNG VON RECHTSANSPR&Uuml;CHEN (WIDERSPRUCH
                    NACH ART. 21 ABS. 1 DSGVO).</p>
                <p>WERDEN IHRE PERSONENBEZOGENEN DATEN VERARBEITET, UM DIREKTWERBUNG ZU BETREIBEN, SO HABEN SIE DAS
                    RECHT, JEDERZEIT WIDERSPRUCH GEGEN DIE VERARBEITUNG SIE BETREFFENDER PERSONENBEZOGENER DATEN ZUM
                    ZWECKE DERARTIGER WERBUNG EINZULEGEN; DIES GILT AUCH F&Uuml;R DAS PROFILING, SOWEIT ES MIT
                    SOLCHER DIREKTWERBUNG IN VERBINDUNG STEHT. WENN SIE WIDERSPRECHEN, WERDEN IHRE PERSONENBEZOGENEN
                    DATEN ANSCHLIESSEND NICHT MEHR ZUM ZWECKE DER DIREKTWERBUNG VERWENDET (WIDERSPRUCH NACH ART. 21
                    ABS. 2 DSGVO).</p>
                <h3 class="my-2 text-lg font-semibold">Beschwerde&shy;recht bei der zust&auml;ndigen
                    Aufsichts&shy;beh&ouml;rde</h3>
                <p>Im Falle von Verst&ouml;&szlig;en gegen die DSGVO steht den Betroffenen ein Beschwerderecht bei
                    einer Aufsichtsbeh&ouml;rde, insbesondere in dem Mitgliedstaat ihres gew&ouml;hnlichen
                    Aufenthalts, ihres Arbeitsplatzes oder des Orts des mutma&szlig;lichen Versto&szlig;es zu. Das
                    Beschwerderecht besteht unbeschadet anderweitiger verwaltungsrechtlicher oder gerichtlicher
                    Rechtsbehelfe.</p>
                <h3 class="my-2 text-lg font-semibold">Recht auf Daten&shy;&uuml;bertrag&shy;barkeit</h3>
                <p>Sie haben das Recht, Daten, die wir auf Grundlage Ihrer Einwilligung oder in Erf&uuml;llung eines
                    Vertrags automatisiert verarbeiten, an sich oder an einen Dritten in einem g&auml;ngigen,
                    maschinenlesbaren Format aush&auml;ndigen zu lassen. Sofern Sie die direkte &Uuml;bertragung der
                    Daten an einen anderen Verantwortlichen verlangen, erfolgt dies nur, soweit es technisch machbar
                    ist.</p>
                <h3 class="my-2 text-lg font-semibold">Auskunft, Berichtigung und L&ouml;schung</h3>
                <p>Sie haben im Rahmen der geltenden gesetzlichen Bestimmungen jederzeit das Recht auf
                    unentgeltliche Auskunft &uuml;ber Ihre gespeicherten personenbezogenen Daten, deren Herkunft und
                    Empf&auml;nger und den Zweck der Datenverarbeitung und ggf. ein Recht auf Berichtigung oder
                    L&ouml;schung dieser Daten. Hierzu sowie zu weiteren Fragen zum Thema personenbezogene Daten
                    k&ouml;nnen Sie sich jederzeit an uns wenden.</p>
                <h3 class="my-2 text-lg font-semibold">Recht auf Einschr&auml;nkung der Verarbeitung</h3>
                <p>Sie haben das Recht, die Einschr&auml;nkung der Verarbeitung Ihrer personenbezogenen Daten zu
                    verlangen. Hierzu k&ouml;nnen Sie sich jederzeit an uns wenden. Das Recht auf Einschr&auml;nkung
                    der Verarbeitung besteht in folgenden F&auml;llen:</p>
                <ul>
                    <li>Wenn Sie die Richtigkeit Ihrer bei uns gespeicherten personenbezogenen Daten bestreiten,
                        ben&ouml;tigen wir in der Regel Zeit, um dies zu &uuml;berpr&uuml;fen. F&uuml;r die Dauer
                        der Pr&uuml;fung haben Sie das Recht, die Einschr&auml;nkung der Verarbeitung Ihrer
                        personenbezogenen Daten zu verlangen.</li>
                    <li>Wenn die Verarbeitung Ihrer personenbezogenen Daten unrechtm&auml;&szlig;ig
                        geschah/geschieht, k&ouml;nnen Sie statt der L&ouml;schung die Einschr&auml;nkung der
                        Datenverarbeitung verlangen.</li>
                    <li>Wenn wir Ihre personenbezogenen Daten nicht mehr ben&ouml;tigen, Sie sie jedoch zur
                        Aus&uuml;bung, Verteidigung oder Geltendmachung von Rechtsanspr&uuml;chen ben&ouml;tigen,
                        haben Sie das Recht, statt der L&ouml;schung die Einschr&auml;nkung der Verarbeitung Ihrer
                        personenbezogenen Daten zu verlangen.</li>
                    <li>Wenn Sie einen Widerspruch nach Art. 21 Abs. 1 DSGVO eingelegt haben, muss eine
                        Abw&auml;gung zwischen Ihren und unseren Interessen vorgenommen werden. Solange noch nicht
                        feststeht, wessen Interessen &uuml;berwiegen, haben Sie das Recht, die Einschr&auml;nkung
                        der Verarbeitung Ihrer personenbezogenen Daten zu verlangen.</li>
                </ul>
                <p>Wenn Sie die Verarbeitung Ihrer personenbezogenen Daten eingeschr&auml;nkt haben, d&uuml;rfen
                    diese Daten &ndash; von ihrer Speicherung abgesehen &ndash; nur mit Ihrer Einwilligung oder zur
                    Geltendmachung, Aus&uuml;bung oder Verteidigung von Rechtsanspr&uuml;chen oder zum Schutz der
                    Rechte einer anderen nat&uuml;rlichen oder juristischen Person oder aus Gr&uuml;nden eines
                    wichtigen &ouml;ffentlichen Interesses der Europ&auml;ischen Union oder eines Mitgliedstaats
                    verarbeitet werden.</p>
                <h3 class="my-2 text-lg font-semibold">SSL- bzw. TLS-Verschl&uuml;sselung</h3>
                <p>Diese Seite nutzt aus Sicherheitsgr&uuml;nden und zum Schutz der &Uuml;bertragung vertraulicher
                    Inhalte, wie zum Beispiel Bestellungen oder Anfragen, die Sie an uns als Seitenbetreiber senden,
                    eine SSL- bzw. TLS-Verschl&uuml;sselung. Eine verschl&uuml;sselte Verbindung erkennen Sie daran,
                    dass die Adresszeile des Browsers von &bdquo;http://&ldquo; auf &bdquo;https://&ldquo; wechselt
                    und an dem Schloss-Symbol in Ihrer Browserzeile.</p>
                <p>Wenn die SSL- bzw. TLS-Verschl&uuml;sselung aktiviert ist, k&ouml;nnen die Daten, die Sie an uns
                    &uuml;bermitteln, nicht von Dritten mitgelesen werden.</p>
                <h2 class="my-2 text-xl font-semibold">4. Datenerfassung auf dieser Website</h2>
                <h3 class="my-2 text-lg font-semibold">Cookies</h3>
                <p>Unsere Internetseiten verwenden so genannte &bdquo;Cookies&ldquo;. Cookies sind kleine
                    Datenpakete und richten auf Ihrem Endger&auml;t keinen Schaden an. Sie werden entweder
                    vor&uuml;bergehend f&uuml;r die Dauer einer Sitzung (Session-Cookies) oder dauerhaft (permanente
                    Cookies) auf Ihrem Endger&auml;t gespeichert. Session-Cookies werden nach Ende Ihres Besuchs
                    automatisch gel&ouml;scht. Permanente Cookies bleiben auf Ihrem Endger&auml;t gespeichert, bis
                    Sie diese selbst l&ouml;schen oder eine automatische L&ouml;schung durch Ihren Webbrowser
                    erfolgt.</p>
                <p>Cookies k&ouml;nnen von uns (First-Party-Cookies) oder von Drittunternehmen stammen (sog.
                    Third-Party-Cookies). Third-Party-Cookies erm&ouml;glichen die Einbindung bestimmter
                    Dienstleistungen von Drittunternehmen innerhalb von Webseiten (z.&nbsp;B. Cookies zur Abwicklung
                    von Zahlungsdienstleistungen).</p>
                <p>Cookies haben verschiedene Funktionen. Zahlreiche Cookies sind technisch notwendig, da bestimmte
                    Webseitenfunktionen ohne diese nicht funktionieren w&uuml;rden (z.&nbsp;B. die Warenkorbfunktion
                    oder die Anzeige von Videos). Andere Cookies k&ouml;nnen zur Auswertung des Nutzerverhaltens
                    oder zu Werbezwecken verwendet werden.</p>
                <p>Cookies, die zur Durchf&uuml;hrung des elektronischen Kommunikationsvorgangs, zur Bereitstellung
                    bestimmter, von Ihnen erw&uuml;nschter Funktionen (z.&nbsp;B. f&uuml;r die Warenkorbfunktion)
                    oder zur Optimierung der Website (z.&nbsp;B. Cookies zur Messung des Webpublikums) erforderlich
                    sind (notwendige Cookies), werden auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO gespeichert,
                    sofern keine andere Rechtsgrundlage angegeben wird. Der Websitebetreiber hat ein berechtigtes
                    Interesse an der Speicherung von notwendigen Cookies zur technisch fehlerfreien und optimierten
                    Bereitstellung seiner Dienste. Sofern eine Einwilligung zur Speicherung von Cookies und
                    vergleichbaren Wiedererkennungstechnologien abgefragt wurde, erfolgt die Verarbeitung
                    ausschlie&szlig;lich auf Grundlage dieser Einwilligung (Art. 6 Abs. 1 lit. a DSGVO und &sect; 25
                    Abs. 1 TDDDG); die Einwilligung ist jederzeit widerrufbar.</p>
                <p>Sie k&ouml;nnen Ihren Browser so einstellen, dass Sie &uuml;ber das Setzen von Cookies informiert
                    werden und Cookies nur im Einzelfall erlauben, die Annahme von Cookies f&uuml;r bestimmte
                    F&auml;lle oder generell ausschlie&szlig;en sowie das automatische L&ouml;schen der Cookies beim
                    Schlie&szlig;en des Browsers aktivieren. Bei der Deaktivierung von Cookies kann die
                    Funktionalit&auml;t dieser Website eingeschr&auml;nkt sein.</p>
                <p>Welche Cookies und Dienste auf dieser Website eingesetzt werden, k&ouml;nnen Sie dieser
                    Datenschutzerkl&auml;rung entnehmen.</p>
                <h3 class="my-2 text-lg font-semibold">Server-Log-Dateien</h3>
                <p>Der Provider der Seiten erhebt und speichert automatisch Informationen in so genannten
                    Server-Log-Dateien, die Ihr Browser automatisch an uns &uuml;bermittelt. Dies sind:</p>
                <ul class="list-disc pb-3 pl-6">
                    <li>Browsertyp und Browserversion</li>
                    <li>verwendetes Betriebssystem</li>
                    <li>Referrer URL</li>
                    <li>Hostname des zugreifenden Rechners</li>
                    <li>Uhrzeit der Serveranfrage</li>
                    <li>IP-Adresse</li>
                </ul>
                <p>Eine Zusammenf&uuml;hrung dieser Daten mit anderen Datenquellen wird nicht vorgenommen.</p>
                <p>Die Erfassung dieser Daten erfolgt auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO. Der
                    Websitebetreiber hat ein berechtigtes Interesse an der technisch fehlerfreien Darstellung und
                    der Optimierung seiner Website &ndash; hierzu m&uuml;ssen die Server-Log-Files erfasst werden.
                </p>
                <h2 class="my-2 text-xl font-semibold">Registrierung, Anmeldung und Nutzerkonto</h2>
                <p>Nutzer können ein Nutzerkonto anlegen. Im Rahmen der Registrierung werden den Nutzern die
                    erforderlichen Pflichtangaben mitgeteilt und zu Zwecken der Bereitstellung des Nutzerkontos auf
                    Grundlage vertraglicher Pflichterfüllung verarbeitet. Zu den verarbeiteten Daten gehören
                    insbesondere die Login-Informationen (Nutzername, Passwort sowie eine E-Mail-Adresse).</p>
                <p>Im Rahmen der Inanspruchnahme unserer Registrierungs- und Anmeldefunktionen sowie der Nutzung des
                    Nutzerkontos speichern wir die IP-Adresse und den Zeitpunkt der jeweiligen Nutzerhandlung. Die
                    Speicherung erfolgt auf Grundlage unserer berechtigten Interessen als auch jener der Nutzer an
                    einem Schutz vor Missbrauch und sonstiger unbefugter Nutzung. Eine Weitergabe dieser Daten an
                    Dritte erfolgt grundsätzlich nicht, es sei denn, es besteht eine gesetzliche Verpflichtung
                    hierzu.</p>
                <p>Die Nutzer können über Vorgänge, die für deren Nutzerkonto relevant sind, wie z. B. technische
                    Änderungen, per E-Mail informiert werden.</p>
                <p class="my-2"><strong>Weitere Hinweise:</strong></p>
                <ul class="list-disc pb-3 pl-6">
                    <li>Registrierung mit Pseudonymen: Nutzer dürfen statt Klarnamen Pseudonyme als
                        Nutzernamen verwenden.</li>
                    <li>Löschung von Daten nach Kündigung: Wenn Nutzer ihr Nutzerkonto gekündigt
                        haben, werden deren Daten im Hinblick auf das Nutzerkonto, vorbehaltlich einer gesetzlichen
                        Erlaubnis, Pflicht oder Einwilligung der Nutzer, gelöscht.</li>
                    <li>Keine Aufbewahrungspflicht für Daten: Es obliegt den Nutzern, ihre Daten
                        bei erfolgter Kündigung vor dem Vertragsende zu sichern. Wir sind berechtigt, sämtliche
                        während der Vertragsdauer gespeicherte Daten des Nutzers unwiederbringlich zu löschen.</li>
                </ul>
                <h3 class="my-2 text-lg font-semibold">Kommentar&shy;funktion auf dieser Website</h3>
                <p>F&uuml;r die Kommentarfunktion auf dieser Seite werden neben Ihrem Kommentar auch Angaben zum
                    Zeitpunkt der Erstellung des Kommentars, Ihre E-Mail-Adresse und der von Ihnen gew&auml;hlte
                    Nutzername gespeichert.</p>
                <h4 class="my-2 text-base font-semibold">Speicherdauer der Kommentare</h4>
                <p>Die Kommentare und die damit verbundenen Daten werden gespeichert und verbleiben auf dieser
                    Website, bis der kommentierte Inhalt vollst&auml;ndig gel&ouml;scht wurde oder die Kommentare
                    aus rechtlichen Gr&uuml;nden gel&ouml;scht werden m&uuml;ssen (z.&nbsp;B. beleidigende
                    Kommentare).</p>
                <h4 class="my-2 text-base font-semibold">Rechtsgrundlage</h4>
                <p>Die Speicherung der Kommentare erfolgt auf Grundlage Ihrer Einwilligung (Art. 6 Abs. 1 lit. a
                    DSGVO). Sie k&ouml;nnen eine von Ihnen erteilte Einwilligung jederzeit widerrufen. Dazu reicht
                    eine formlose Mitteilung per E-Mail an uns. Die Rechtm&auml;&szlig;igkeit der bereits erfolgten
                    Datenverarbeitungsvorg&auml;nge bleibt vom Widerruf unber&uuml;hrt.</p>
                <h2 class="my-2 text-xl font-semibold">5. Newsletter</h2>
                <h3 class="my-2 text-lg font-semibold">Newsletter&shy;daten</h3>
                <p>Wenn Sie den auf der Website angebotenen Newsletter beziehen m&ouml;chten, ben&ouml;tigen wir von
                    Ihnen eine E-Mail-Adresse sowie Informationen, welche uns die &Uuml;berpr&uuml;fung gestatten,
                    dass Sie der Inhaber der angegebenen E-Mail-Adresse sind und mit dem Empfang des Newsletters
                    einverstanden sind. Weitere Daten werden nicht bzw. nur auf freiwilliger Basis erhoben. Diese
                    Daten verwenden wir ausschlie&szlig;lich f&uuml;r den Versand der angeforderten Informationen
                    und geben diese nicht an Dritte weiter.</p>
                <p>Die Verarbeitung der in das Newsletteranmeldeformular eingegebenen Daten erfolgt
                    ausschlie&szlig;lich auf Grundlage Ihrer Einwilligung (Art. 6 Abs. 1 lit. a DSGVO). Die erteilte
                    Einwilligung zur Speicherung der Daten, der E-Mail-Adresse sowie deren Nutzung zum Versand des
                    Newsletters k&ouml;nnen Sie jederzeit widerrufen, etwa &uuml;ber den
                    &bdquo;Austragen&ldquo;-Link im Newsletter. Die Rechtm&auml;&szlig;igkeit der bereits erfolgten
                    Datenverarbeitungsvorg&auml;nge bleibt vom Widerruf unber&uuml;hrt.</p>
                <p>Die von Ihnen zum Zwecke des Newsletter-Bezugs bei uns hinterlegten Daten werden von uns bis zu
                    Ihrer Austragung aus dem Newsletter bei uns bzw. dem Newsletterdiensteanbieter gespeichert und
                    nach der Abbestellung des Newsletters oder nach Zweckfortfall aus der Newsletterverteilerliste
                    gel&ouml;scht. Wir behalten uns vor, E-Mail-Adressen aus unserem Newsletterverteiler nach
                    eigenem Ermessen im Rahmen unseres berechtigten Interesses nach Art. 6 Abs. 1 lit. f DSGVO zu
                    l&ouml;schen oder zu sperren.</p>
                <p>Daten, die zu anderen Zwecken bei uns gespeichert wurden, bleiben hiervon unber&uuml;hrt.</p>
                <p>Nach Ihrer Austragung aus der Newsletterverteilerliste wird Ihre E-Mail-Adresse bei uns bzw. dem
                    Newsletterdiensteanbieter ggf. in einer Blacklist gespeichert, sofern dies zur Verhinderung
                    k&uuml;nftiger Mailings erforderlich ist. Die Daten aus der Blacklist werden nur f&uuml;r diesen
                    Zweck verwendet und nicht mit anderen Daten zusammengef&uuml;hrt. Dies dient sowohl Ihrem
                    Interesse als auch unserem Interesse an der Einhaltung der gesetzlichen Vorgaben beim Versand
                    von Newslettern (berechtigtes Interesse im Sinne des Art. 6 Abs. 1 lit. f DSGVO). Die
                    Speicherung in der Blacklist ist zeitlich nicht befristet. <strong>Sie k&ouml;nnen der
                        Speicherung widersprechen, sofern Ihre Interessen unser berechtigtes Interesse
                        &uuml;berwiegen.</strong></p>

                <p>Quelle: <a class="font-medium text-c-primary underline underline-offset-4 hover:text-c-text"
                        href="https://www.e-recht24.de">e-recht24.de</a></p>
            </div>
        </div>

            <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
                <div class="app-surface overflow-hidden p-4 sm:p-6" id="privacy-policy">
                <x-header2>Privacy policy</x-header2>
                <p>1. data protection at a glance</p>
                <p>
                    General information</p>
                <p>
                <p>The following information provides a simple overview of what happens to your personal data when
                    you
                    visit this website. Personal data is any data that can be used to identify you personally. For
                    detailed information on the subject of data protection, please refer to our data protection
                    declaration listed below this text.</p>

                <p>Data collection on this website</p>
                <p>
                    Who is responsible for data collection on this website?</p>
                <p>
                    Data processing on this website is carried out by the website operator. You can find their
                    contact
                    details in the "Information on the controller" section of this privacy policy.</p>

                <p>How do we collect your data?</p>
                <p>
                    On the one hand, your data is collected when you provide it to us. This may, for example, be
                    data
                    that you enter in a contact form.</p>

                <p>Other data is collected automatically or with your consent by our IT systems when you visit the
                    website. This is primarily technical data (e.g. internet browser, operating system or time of
                    page
                    view). This data is collected automatically as soon as you enter this website.</p>

                <p>What do we use your data for?</p>
                <p>
                    Some of the data is collected to ensure that the website is provided without errors. Other data
                    may
                    be used to analyse your user behaviour.</p>

                <p>What rights do you have regarding your data?</p>
                <p>
                    You have the right to receive information about the origin, recipient and purpose of your stored
                    personal data free of charge at any time. You also have the right to request the correction or
                    deletion of this data. If you have given your consent to data processing, you can revoke this
                    consent at any time for the future. You also have the right to request the restriction of the
                    processing of your personal data under certain circumstances. You also have the right to lodge a
                    complaint with the competent supervisory authority.</p>

                <p>You can contact us at any time regarding this and other questions on the subject of data
                    protection.</p>

                <p>2. hosting</p>
                <p>
                    We host the content of our website with the following provider:

                </p>
                <p>External hosting</p>
                <p>
                    This website is hosted externally. The personal data collected on this website is stored on the
                    servers of the hoster(s). This may include IP addresses, contact requests, meta and
                    communication
                    data, contract data, contact details, names, website accesses and other data generated via a
                    website.</p>

                <p>External hosting is carried out for the purpose of fulfilling the contract with our potential and
                    existing customers (Art. 6 para. 1 lit. b GDPR) and in the interest of a secure, fast and
                    efficient
                    provision of our online offer by a professional provider (Art. 6 para. 1 lit. f GDPR). If a
                    corresponding consent has been requested, the processing is carried out exclusively on the basis
                    of
                    Art. 6 para. 1 lit. a GDPR and § 25 para. 1 TDDDG, insofar as the consent includes the storage
                    of
                    cookies or access to information in the user's end device (e.g. device fingerprinting) within
                    the
                    meaning of the TDDDG. Consent can be revoked at any time.</p>

                <p>Our hoster(s) will only process your data to the extent necessary to fulfil its performance
                    obligations and follow our instructions with regard to this data.</p>

                <p>We use the following hoster(s):</p>
                <p>

                    TrafficPlex GmbH</p>
                <p>
                    Konsul-Smidt-Str. 90</p>
                <p>
                    28217 Bremen, Germany</p>
                <p>
                </p>
                <p>
                    Order processing</p>
                <p>
                    We have concluded an order processing contract (AVV) for the use of the above-mentioned service.
                    This is a contract prescribed by data protection law, which ensures that the personal data of
                    our
                    website visitors is only processed in accordance with our instructions and in compliance with
                    the
                    GDPR.</p>

                <p>3 General notes and mandatory information</p>
                <p>
                    Data protection</p>
                <p>
                    The operators of this website take the protection of your personal data very seriously. We treat
                    your personal data confidentially and in accordance with the statutory data protection
                    regulations
                    and this privacy policy.</p>

                <p>When you use this website, various personal data is collected. Personal data is data that can be
                    used to identify you personally. This privacy policy explains what data we collect and what we
                    use
                    it for. It also explains how and for what purpose this is done.</p>

                <p>We would like to point out that data transmission over the Internet (e.g. when communicating by
                    email) may be subject to security vulnerabilities. Complete protection of data against access by
                    third parties is not possible.</p>

                <p>Note on the responsible body</p>
                <p>
                    The party responsible for data processing on this website is</p>
                <div class="my-2">
                    <img src="{{ asset('images/impressum-contact-protected.png') }}" alt=" Information"
                        width="180" data-protected>
                </div>
                <p>Contact:</p>
                <div class="my-2">
                    <img src="{{ asset('images/impressum-mail-protected.png') }}" alt=" Information" width="200" data-protected>
                </div>
                <p>The controller is the natural or legal person who alone or jointly with others determines the
                    purposes and means of the processing of personal data (e.g. names, email addresses, etc.).</p>

                <p>Storage period</p>
                <p>
                    Unless a more specific storage period has been specified in this privacy policy, your personal
                    data
                    will remain with us until the purpose for processing the data no longer applies. If you assert a
                    justified request for deletion or revoke your consent to data processing, your data will be
                    deleted
                    unless we have other legally permissible reasons for storing your personal data (e.g. retention
                    periods under tax or commercial law); in the latter case, deletion will take place after these
                    reasons no longer apply.</p>

                <p>General information on the legal basis for data processing on this website</p>
                <p>
                    If you have consented to data processing, we process your personal data on the basis of Art. 6
                    para.
                    1 lit. a GDPR or Art. 9 para. 2 lit. a GDPR, insofar as special categories of data are processed
                    in
                    accordance with Art. 9 para. 1 GDPR. In the event of express consent to the transfer of personal
                    data to third countries, data processing is also carried out on the basis of Art. 49 para. 1
                    lit. a
                    GDPR. If you have consented to the storage of cookies or access to information in your end
                    device
                    (e.g. via device fingerprinting), the data processing is also carried out on the basis of
                    Section 25
                    (1) TDDDG. Consent can be revoked at any time. If your data is required for the fulfilment of a
                    contract or for the implementation of pre-contractual measures, we process your data on the
                    basis of
                    Art. 6 para. 1 lit. b GDPR. Furthermore, we process your data if this is necessary to fulfil a
                    legal
                    obligation on the basis of Art. 6 para. 1 lit. c GDPR. Data processing may also be carried out
                    on
                    the basis of our legitimate interest in accordance with Art. 6 para. 1 lit. f GDPR. Information
                    on
                    the relevant legal bases in each individual case is provided in the following paragraphs of this
                    privacy policy.</p>

                <p>Recipients of personal data</p>
                <p>
                    As part of our business activities, we work together with various external organisations. In
                    some
                    cases, it is also necessary to transfer personal data to these external bodies. We only pass on
                    personal data to external bodies if this is necessary for the fulfilment of a contract, if we
                    are
                    legally obliged to do so (e.g. passing on data to tax authorities), if we have a legitimate
                    interest
                    in the transfer in accordance with Art. 6 para. 1 lit. f GDPR or if another legal basis permits
                    the
                    transfer of data. When using processors, we only pass on our customers' personal data on the
                    basis
                    of a valid contract for order processing. In the case of joint processing, a joint processing
                    agreement is concluded.</p>

                <p>Revocation of your consent to data processing</p>
                <p>
                    Many data processing operations are only possible with your express consent. You can revoke any
                    consent you have already given at any time. The legality of the data processing carried out
                    until
                    the revocation remains unaffected by the revocation.</p>

                <p>Right to object to data collection in special cases and to direct advertising (Art. 21 GDPR)</p>
                <p>
                    IF THE DATA PROCESSING IS BASED ON ART. 6 ABS. 1 LIT. E OR F GDPR, YOU HAVE THE RIGHT TO OBJECT
                    TO
                    THE PROCESSING OF YOUR PERSONAL DATA AT ANY TIME ON GROUNDS RELATING TO YOUR PARTICULAR
                    SITUATION;
                    THIS ALSO APPLIES TO PROFILING BASED ON THESE PROVISIONS. THE RESPECTIVE LEGAL BASIS ON WHICH
                    PROCESSING IS BASED CAN BE FOUND IN THIS PRIVACY POLICY. IF YOU OBJECT, WE WILL NO LONGER
                    PROCESS
                    YOUR PERSONAL DATA CONCERNED UNLESS WE CAN DEMONSTRATE COMPELLING LEGITIMATE GROUNDS FOR THE
                    PROCESSING WHICH OVERRIDE YOUR INTERESTS, RIGHTS AND FREEDOMS OR THE PROCESSING SERVES THE
                    ESTABLISHMENT, EXERCISE OR DEFENCE OF LEGAL CLAIMS (OBJECTION PURSUANT TO ART. 21 PARA. 1 GDPR).
                </p>

                <p>IF YOUR PERSONAL DATA ARE PROCESSED FOR THE PURPOSE OF DIRECT MARKETING, YOU HAVE THE RIGHT TO
                    OBJECT AT ANY TIME TO THE PROCESSING OF PERSONAL DATA CONCERNING YOU FOR THE PURPOSE OF SUCH
                    MARKETING; THIS ALSO APPLIES TO PROFILING INSOFAR AS IT IS RELATED TO SUCH DIRECT MARKETING. IF
                    YOU
                    OBJECT, YOUR PERSONAL DATA WILL SUBSEQUENTLY NO LONGER BE USED FOR THE PURPOSE OF DIRECT
                    MARKETING
                    (OBJECTION PURSUANT TO ART. 21 PARA. 2 GDPR).</p>

                <p>Right to lodge a complaint with the competent supervisory authority</p>
                <p>
                    In the event of violations of the GDPR, data subjects have the right to lodge a complaint with a
                    supervisory authority, in particular in the Member State of their habitual residence, place of
                    work
                    or place of the alleged violation. The right to lodge a complaint is without prejudice to any
                    other
                    administrative or judicial remedy.</p>

                <p>Right to data portability</p>
                <p>
                    You have the right to have data that we process automatically on the basis of your consent or in
                    fulfilment of a contract handed over to you or to a third party in a commonly used,
                    machine-readable
                    format. If you request the direct transfer of the data to another controller, this will only
                    take
                    place if it is technically feasible.</p>

                <p>Information, rectification and erasure</p>
                <p>
                    Within the framework of the applicable legal provisions, you have the right at any time to free
                    information about your stored personal data, its origin and recipient and the purpose of the
                    data
                    processing and, if necessary, a right to correction or deletion of this data. You can contact us
                    at
                    any time regarding this and other questions on the subject of personal data.</p>

                <p>Right to restriction of processing</p>
                <p>
                    You have the right to request the restriction of the processing of your personal data. You can
                    contact us at any time to do this. The right to restriction of processing exists in the
                    following
                    cases:

                    If you dispute the accuracy of your personal data stored by us, we generally need time to verify
                    this. For the duration of the review, you have the right to request that the processing of your
                    personal data be restricted.</p>
                <p>
                    If the processing of your personal data was/is unlawful, you can request the restriction of data
                    processing instead of erasure.</p>
                <p>
                    If we no longer need your personal data, but you need it for the exercise, defence or assertion
                    of
                    legal claims, you have the right to request the restriction of the processing of your personal
                    data
                    instead of its erasure.</p>
                <p>
                    If you have lodged an objection in accordance with Art. 21 para. 1 GDPR, a balance must be
                    struck
                    between your interests and ours. As long as it has not yet been determined whose interests
                    prevail,
                    you have the right to request the restriction of the processing of your personal data.</p>
                <p>
                    If you have restricted the processing of your personal data, this data - apart from its storage
                    -
                    may only be processed with your consent or for the establishment, exercise or defence of legal
                    claims or for the protection of the rights of another natural or legal person or for reasons of
                    important public interest of the European Union or of a Member State.</p>

                <p>SSL or TLS encryption</p>
                <p>
                    This site uses SSL or TLS encryption for security reasons and to protect the transmission of
                    confidential content, such as orders or enquiries that you send to us as the site operator. You
                    can
                    recognise an encrypted connection by the fact that the address line of the browser changes from
                    "http://" to "https://" and by the lock symbol in your browser line.</p>

                <p>If SSL or TLS encryption is activated, the data you transmit to us cannot be read by third
                    parties.</p>

                <p>4. data collection on this website</p>
                <p>
                    Cookies</p>
                <p>
                    Our Internet pages use so-called "cookies". Cookies are small data packets and do not cause any
                    damage to your end device. They are stored on your device either temporarily for the duration of
                    a
                    session (session cookies) or permanently (permanent cookies). Session cookies are automatically
                    deleted at the end of your visit. Permanent cookies remain stored on your end device until you
                    delete them yourself or they are automatically deleted by your web browser.</p>

                <p>Cookies may originate from us (first-party cookies) or from third-party companies (so-called
                    third-party cookies). Third-party cookies enable the integration of certain services from
                    third-party companies within websites (e.g. cookies for processing payment services).</p>

                <p>Cookies have various functions. Many cookies are technically necessary, as certain website
                    functions
                    would not work without them (e.g. the shopping basket function or the display of videos). Other
                    cookies can be used to analyse user behaviour or for advertising purposes.</p>

                <p>Cookies that are required to carry out the electronic communication process, to provide certain
                    functions that you have requested (e.g. for the shopping basket function) or to optimise the
                    website
                    (e.g. cookies to measure the web audience) (necessary cookies) are stored on the basis of Art. 6
                    para. 1 lit. f GDPR, unless another legal basis is specified. The website operator has a
                    legitimate
                    interest in the storage of necessary cookies for the technically error-free and optimised
                    provision
                    of its services. If consent to the storage of cookies and comparable recognition technologies
                    has
                    been requested, the processing is carried out exclusively on the basis of this consent (Art. 6
                    para.
                    1 lit. a GDPR and § 25 para. 1 TDDDG); the consent can be revoked at any time.</p>

                <p>You can set your browser so that you are informed about the setting of cookies and only allow
                    cookies in individual cases, exclude the acceptance of cookies for certain cases or in general
                    and
                    activate the automatic deletion of cookies when closing the browser. If cookies are deactivated,
                    the
                    functionality of this website may be restricted.</p>

                <p>You can find out which cookies and services are used on this website in this privacy policy.</p>

                <p>Server log files</p>
                <p>
                    The provider of the pages automatically collects and stores information in so-called server log
                    files, which your browser automatically transmits to us. These are
                </p>
                <p>
                    Browser type and browser version</p>
                <p>
                    Operating system used</p>
                <p>
                    Referrer URL</p>
                <p>
                    Host name of the accessing computer</p>
                <p>
                    Time of the server enquiry</p>
                <p>
                    IP address</p>
                <p>
                    This data is not merged with other data sources.</p>

                <p>This data is collected on the basis of Art. 6 para. 1 lit. f GDPR. The website operator has a
                    legitimate interest in the technically error-free presentation and optimisation of its website -
                    the
                    server log files must be recorded for this purpose.</p>

                <p>Registration, login and user account</p>
                <p>
                    Users can create a user account. As part of the registration process, users are provided with
                    the
                    required mandatory information and processed for the purpose of providing the user account on
                    the
                    basis of contractual fulfilment of obligations. The processed data includes in particular the
                    login
                    information (user name, password and an e-mail address).</p>

                <p>As part of the use of our registration and login functions and the use of the user account, we
                    store
                    the IP address and the time of the respective user action. This data is stored on the basis of
                    our
                    legitimate interests and those of the user in protection against misuse and other unauthorised
                    use.
                    This data is not passed on to third parties unless there is a legal obligation to do so.</p>

                <p>Users can be informed by email about processes that are relevant to their user account, such as
                    technical changes.</p>

                <p>Further information:</p>
                <p>

                    Registration with pseudonyms: Users may use pseudonyms as usernames instead of real names.</p>
                <p>
                    Deletion of data after cancellation: If users have cancelled their user account, their data
                    relating
                    to the user account will be deleted, subject to legal permission, obligation or user consent.
                </p>
                <p>
                    No obligation to retain data: It is the responsibility of users to back up their data before the
                    end
                    of the contract in the event of cancellation. We are authorised to irretrievably delete all user
                    data stored during the term of the contract.</p>
                <p>
                    Comment function on this website</p>
                <p>
                    For the comment function on this site, in addition to your comment, details of the time the
                    comment
                    was created, your e-mail address and the user name you have chosen are also stored.</p>

                <p>Storage duration of the comments</p>
                <p>
                    The comments and the associated data are stored and remain on this website until the content
                    commented on has been completely deleted or the comments have to be deleted for legal reasons
                    (e.g.
                    offensive comments).</p>

                <p>Legal basis</p>
                <p>
                    Comments are stored on the basis of your consent (Art. 6 para. 1 lit. a GDPR). You can revoke
                    your
                    consent at any time. All you need to do is send us an informal email. The legality of the data
                    processing operations already carried out remains unaffected by the revocation.</p>

                <p>5. newsletter</p>
                <p>
                    Newsletter data</p>
                <p>
                    If you would like to receive the newsletter offered on the website, we require an e-mail address
                    from you as well as information that allows us to verify that you are the owner of the e-mail
                    address provided and that you agree to receive the newsletter. No further data is collected, or
                    only
                    on a voluntary basis. We use this data exclusively for sending the requested information and do
                    not
                    pass it on to third parties.</p>

                <p>The data entered in the newsletter registration form is processed exclusively on the basis of
                    your
                    consent (Art. 6 para. 1 lit. a GDPR). You can revoke your consent to the storage of the data,
                    the
                    e-mail address and its use for sending the newsletter at any time, for example via the
                    "unsubscribe"
                    link in the newsletter. The legality of the data processing operations that have already taken
                    place
                    remains unaffected by the cancellation.</p>

                <p>The data you provide us with for the purpose of subscribing to the newsletter will be stored by
                    us
                    or the newsletter service provider until you unsubscribe from the newsletter and deleted from
                    the
                    newsletter distribution list after you unsubscribe from the newsletter or after the purpose has
                    ceased to exist. We reserve the right to delete or block e-mail addresses from our newsletter
                    distribution list at our own discretion within the scope of our legitimate interest in
                    accordance
                    with Art. 6 para. 1 lit. f GDPR.</p>

                <p>Data stored by us for other purposes remains unaffected by this.</p>

                <p>After you unsubscribe from the newsletter distribution list, your email address may be stored by
                    us
                    or the newsletter service provider in a blacklist if this is necessary to prevent future
                    mailings.
                    The data from the blacklist will only be used for this purpose and will not be merged with other
                    data. This serves both your interest and our interest in complying with the legal requirements
                    when
                    sending newsletters (legitimate interest within the meaning of Art. 6 para. 1 lit. f GDPR).
                    Storage
                    in the blacklist is not limited in time.</p>
                <p>You can object to the storage if your interests outweigh
                    our legitimate interest.</p>
                <p>Source: <a class="font-medium text-c-primary underline underline-offset-4 hover:text-c-text"
                        href="https://www.e-recht24.de">e-recht24.de</a></p>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
