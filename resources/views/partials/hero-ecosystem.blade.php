{{-- Homepage hero illustration: one connected WEDO digital ecosystem. --}}
<div class="hero-ecosystem" data-reveal data-delay="120" role="img" aria-label="A connected WEDO digital ecosystem showing a website, domain names, cloud hosting, applications, ChatGPT Business verification and business growth.">
    <svg class="eco-svg" viewBox="0 0 680 620" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="ecoFrame" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#24456f" />
                <stop offset="0.55" stop-color="#17335a" />
                <stop offset="1" stop-color="#102747" />
            </linearGradient>
            <linearGradient id="ecoScreen" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#fffaf3" />
                <stop offset="1" stop-color="#f7eee3" />
            </linearGradient>
            <linearGradient id="ecoNavy" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#203d66" />
                <stop offset="1" stop-color="#122947" />
            </linearGradient>
            <linearGradient id="ecoOrange" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#ff8a2b" />
                <stop offset="0.55" stop-color="#ff6600" />
                <stop offset="1" stop-color="#f25500" />
            </linearGradient>
            <radialGradient id="ecoWarm">
                <stop offset="0" stop-color="#ff6600" stop-opacity="0.2" />
                <stop offset="0.55" stop-color="#ff6600" stop-opacity="0.07" />
                <stop offset="1" stop-color="#ff6600" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="ecoNavyGlow">
                <stop offset="0" stop-color="#1a355d" stop-opacity="0.13" />
                <stop offset="0.6" stop-color="#1a355d" stop-opacity="0.04" />
                <stop offset="1" stop-color="#1a355d" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="ecoShadow">
                <stop offset="0" stop-color="#1a355d" stop-opacity="0.2" />
                <stop offset="0.55" stop-color="#1a355d" stop-opacity="0.08" />
                <stop offset="1" stop-color="#1a355d" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="ecoFade">
                <stop offset="0" stop-color="#ffffff" stop-opacity="0.9" />
                <stop offset="0.66" stop-color="#ffffff" stop-opacity="0.28" />
                <stop offset="1" stop-color="#ffffff" stop-opacity="0" />
            </radialGradient>
            <pattern id="ecoDots" width="22" height="22" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="1.3" fill="#1a355d" opacity="0.16" />
            </pattern>
            <mask id="ecoDotsMask">
                <rect x="16" y="16" width="648" height="588" fill="url(#ecoFade)" />
            </mask>
            <clipPath id="ecoBrowserClip">
                <rect x="132" y="166" width="324" height="220" rx="8" />
            </clipPath>
            <clipPath id="ecoPanelClip">
                <rect x="302" y="200" width="136" height="92" rx="10" />
            </clipPath>
        </defs>

        {{-- Atmosphere ------------------------------------------------- --}}
        <ellipse cx="512" cy="140" rx="205" ry="180" fill="url(#ecoWarm)" />
        <ellipse cx="120" cy="500" rx="235" ry="190" fill="url(#ecoNavyGlow)" />
        <rect x="16" y="16" width="648" height="588" fill="url(#ecoDots)" mask="url(#ecoDotsMask)" />

        <g class="eco-orbits" fill="none" stroke="#1a355d">
            <circle class="eco-orbit" cx="350" cy="310" r="278" stroke-opacity="0.14" stroke-dasharray="2 14" />
            <circle class="eco-orbit eco-orbit-slow" cx="350" cy="310" r="206" stroke-opacity="0.1" stroke-dasharray="1 12" />
        </g>

        {{-- Connected network ------------------------------------------ --}}
        <g class="eco-links" fill="none" stroke-linecap="round">
            <path id="eco-link-1" class="eco-link" pathLength="1" d="M466 392 C 380 360 200 310 70 224" stroke="#ff6600" stroke-opacity="0.68" stroke-width="1.35" style="--link-order: 1" />
            <path id="eco-link-2" class="eco-link" pathLength="1" d="M466 392 C 400 460 330 486 246 470" stroke="#1a355d" stroke-opacity="0.45" stroke-width="1.25" style="--link-order: 2" />
            <path id="eco-link-3" class="eco-link" pathLength="1" d="M466 392 C 440 442 418 458 392 474" stroke="#ff6600" stroke-opacity="0.6" stroke-width="1.25" style="--link-order: 3" />
            <path id="eco-link-4" class="eco-link" pathLength="1" d="M466 392 C 486 440 500 470 512 490" stroke="#1a355d" stroke-opacity="0.4" stroke-width="1.25" style="--link-order: 4" />
            <path id="eco-link-5" class="eco-link" pathLength="1" d="M466 392 C 486 370 520 360 556 354" stroke="#1a355d" stroke-opacity="0.4" stroke-width="1.25" style="--link-order: 5" />
            <path id="eco-link-6" class="eco-link" pathLength="1" d="M466 392 C 482 320 494 240 518 174" stroke="#1a355d" stroke-opacity="0.36" stroke-width="1.25" style="--link-order: 6" />
        </g>

        {{-- Signals travelling from the hub to each node -------------- --}}
        <g class="eco-packets" fill="#ff6600">
            <circle class="eco-packet" r="2.4">
                <animateMotion dur="2.8s" begin="-0.4s" repeatCount="indefinite">
                    <mpath href="#eco-link-1" xlink:href="#eco-link-1" />
                </animateMotion>
            </circle>
            <circle class="eco-packet" r="2.1">
                <animateMotion dur="3.5s" begin="-1.6s" repeatCount="indefinite">
                    <mpath href="#eco-link-2" xlink:href="#eco-link-2" />
                </animateMotion>
            </circle>
            <circle class="eco-packet" r="2" fill="#ff6600" fill-opacity="0.8">
                <animateMotion dur="3.1s" begin="-0.9s" repeatCount="indefinite">
                    <mpath href="#eco-link-3" xlink:href="#eco-link-3" />
                </animateMotion>
            </circle>
            <circle class="eco-packet" r="1.9">
                <animateMotion dur="3.8s" begin="-2.3s" repeatCount="indefinite">
                    <mpath href="#eco-link-4" xlink:href="#eco-link-4" />
                </animateMotion>
            </circle>
            <circle class="eco-packet" r="2" fill="#ff6600" fill-opacity="0.85">
                <animateMotion dur="3.3s" begin="-1.1s" repeatCount="indefinite">
                    <mpath href="#eco-link-5" xlink:href="#eco-link-5" />
                </animateMotion>
            </circle>
            <circle class="eco-packet" r="2.2">
                <animateMotion dur="4.2s" begin="-2.8s" repeatCount="indefinite">
                    <mpath href="#eco-link-6" xlink:href="#eco-link-6" />
                </animateMotion>
            </circle>
        </g>

        {{-- Ambient contact shadows ------------------------------------ --}}
        <g class="eco-shadows" fill="url(#ecoShadow)">
            <ellipse cx="294" cy="406" rx="198" ry="31" />
            <ellipse cx="560" cy="362" rx="102" ry="19" />
            <ellipse cx="568" cy="532" rx="72" ry="15" />
            <ellipse cx="147" cy="550" rx="118" ry="20" />
            <ellipse cx="386" cy="598" rx="112" ry="18" />
            <ellipse cx="520" cy="180" rx="56" ry="13" />
        </g>

        {{-- Domain registry -------------------------------------------- --}}
        <g class="eco-item eco-domains" style="--sx: 14px; --sy: -9px; --sr: 3deg; --order: 2; --fx: -4px; --fy: 2px">
            <text x="28" y="88" font-size="9" font-weight="700" letter-spacing="0.18em" fill="#616b78" opacity="0.85">DOMAINS</text>

            <g transform="rotate(-4 70 113)">
                <rect x="28" y="98" width="84" height="30" rx="15" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.12" />
                <circle cx="42" cy="113" r="5" fill="none" stroke="#1a355d" stroke-opacity="0.55" stroke-width="0.9" />
                <ellipse cx="42" cy="113" rx="2.1" ry="5" fill="none" stroke="#1a355d" stroke-opacity="0.4" stroke-width="0.7" />
                <path d="M37.4 111.4h9.2M37.4 114.6h9.2" stroke="#1a355d" stroke-opacity="0.35" stroke-width="0.7" />
                <text x="53" y="117" font-size="9.5" font-weight="700" fill="#1a355d">.com</text>
                <circle class="eco-success" cx="100" cy="113" r="6" fill="#ff6600" />
                <path class="eco-success" d="M97.2 113l2 2.1 3.8-4.2" fill="none" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
            </g>

            <g transform="rotate(3 83 155)">
                <rect x="42" y="140" width="82" height="30" rx="15" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.12" />
                <circle cx="56" cy="155" r="5" fill="none" stroke="#1a355d" stroke-opacity="0.55" stroke-width="0.9" />
                <ellipse cx="56" cy="155" rx="2.1" ry="5" fill="none" stroke="#1a355d" stroke-opacity="0.4" stroke-width="0.7" />
                <path d="M51.4 153.4h9.2M51.4 156.6h9.2" stroke="#1a355d" stroke-opacity="0.35" stroke-width="0.7" />
                <text x="67" y="159" font-size="9.5" font-weight="700" fill="#1a355d">.org</text>
                <circle class="eco-success" cx="112" cy="155" r="6" fill="#ff6600" />
                <path class="eco-success" d="M109.2 155l2 2.1 3.8-4.2" fill="none" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
            </g>

            <g transform="rotate(-2 69 197)">
                <rect x="20" y="182" width="98" height="30" rx="15" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.12" />
                <circle cx="34" cy="197" r="5" fill="none" stroke="#1a355d" stroke-opacity="0.55" stroke-width="0.9" />
                <ellipse cx="34" cy="197" rx="2.1" ry="5" fill="none" stroke="#1a355d" stroke-opacity="0.4" stroke-width="0.7" />
                <path d="M29.4 195.4h9.2M29.4 198.6h9.2" stroke="#1a355d" stroke-opacity="0.35" stroke-width="0.7" />
                <text x="45" y="201" font-size="9.5" font-weight="700" fill="#1a355d">.co.za</text>
                <circle class="eco-success" cx="106" cy="197" r="6" fill="#ff6600" />
                <path class="eco-success" d="M103.2 197l2 2.1 3.8-4.2" fill="none" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
            </g>
        </g>

        {{-- Website / browser ----------------------------------------- --}}
        <g class="eco-item eco-browser" style="--sx: -10px; --sy: 12px; --sr: -2.2deg; --order: 0; --fx: 3px; --fy: -2px">
            <rect x="124" y="136" width="340" height="258" rx="16" fill="url(#ecoFrame)" />
            <path d="M140 136h308a16 16 0 0 1 16 16v14H124v-14a16 16 0 0 1 16-16z" fill="#0e2240" />
            <circle cx="144" cy="151" r="3" fill="#f4ebe1" opacity="0.35" />
            <circle cx="156" cy="151" r="3" fill="#ff6600" />
            <circle cx="168" cy="151" r="3" fill="#f4ebe1" opacity="0.18" />
            <rect x="238" y="144" width="112" height="14" rx="7" fill="#1b3a61" />
            <path d="M245 151.4v-1.6a2 2 0 0 1 4 0v1.6M244.4 151.4h5.2v3.2h-5.2z" fill="#f4ebe1" opacity="0.55" />
            <text x="296" y="153.6" text-anchor="middle" font-size="6.4" fill="#f4ebe1" opacity="0.72">wedo.co.za</text>
            <rect x="132" y="166" width="324" height="220" rx="8" fill="url(#ecoScreen)" />

            <g clip-path="url(#ecoBrowserClip)">
                <text x="144" y="192" font-family="'Cormorant Garamond', Georgia, serif" font-size="12.5" font-weight="700" fill="#1a355d">WeDo.</text>
                <text x="296" y="190" font-size="5.3" fill="#616b78">Work</text>
                <text x="318" y="190" font-size="5.3" fill="#616b78">Journal</text>
                <text x="344" y="190" font-size="5.3" fill="#616b78">About</text>
                <rect x="390" y="180" width="52" height="14" rx="7" fill="#1a355d" />
                <text x="416" y="189.4" text-anchor="middle" font-size="5.1" fill="#ffffff">Let's talk</text>

                <text x="144" y="223" font-size="16.5" font-weight="700" letter-spacing="-0.4" fill="#1a355d">Build. Host.</text>
                <text x="144" y="242" font-size="16.5" font-weight="700" letter-spacing="-0.4" fill="#1a355d">Grow<tspan fill="#ff6600">.</tspan></text>
                <text x="144" y="256" font-size="5.3" fill="#616b78">One team for your whole</text>
                <text x="144" y="264" font-size="5.3" fill="#616b78">digital presence.</text>
                <rect x="144" y="272" width="58" height="15" rx="7.5" fill="url(#ecoOrange)" />
                <text x="173" y="281.8" text-anchor="middle" font-size="5.6" font-weight="700" fill="#ffffff">Start a project</text>
                <text x="210" y="282" font-size="5.2" fill="#1a355d">See our work <tspan fill="#ff6600">↗</tspan></text>

                <rect x="302" y="200" width="136" height="92" rx="10" fill="url(#ecoNavy)" />
                <g clip-path="url(#ecoPanelClip)">
                    <ellipse cx="372" cy="232" rx="62" ry="46" fill="url(#ecoWarm)" />
                    <circle cx="372" cy="246" r="32" fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-dasharray="2 4" />
                    <rect x="318" y="216" width="68" height="42" rx="6" fill="#fbf5ec" />
                    <rect x="326" y="224" width="22" height="3" rx="1.5" fill="#1a355d" opacity="0.7" />
                    <rect x="326" y="231" width="34" height="2" rx="1" fill="#1a355d" opacity="0.22" />
                    <rect x="326" y="236" width="28" height="2" rx="1" fill="#1a355d" opacity="0.22" />
                    <rect x="326" y="244" width="14" height="7" rx="3.5" fill="#ff6600" />
                    <rect x="368" y="218" width="52" height="30" rx="5" fill="#ffffff" fill-opacity="0.13" stroke="#ffffff" stroke-opacity="0.25" />
                    <circle cx="378" cy="228" r="4" fill="#ff6600" />
                    <rect x="386" y="225" width="24" height="2.5" rx="1.25" fill="#ffffff" opacity="0.7" />
                    <rect x="376" y="236" width="34" height="2" rx="1" fill="#ffffff" opacity="0.28" />
                    <rect x="376" y="241" width="22" height="2" rx="1" fill="#ffffff" opacity="0.28" />
                    <circle cx="408" cy="212" r="6" fill="#ff6600" fill-opacity="0.9" />
                    <text x="370" y="286" text-anchor="middle" font-size="4.6" fill="#f4ebe1" opacity="0.6">wedo.co.za</text>
                </g>

                <path d="M144 308h298" stroke="#1a355d" stroke-opacity="0.1" />
                <text x="144" y="327" font-size="5.9" fill="#616b78">24 websites <tspan fill="#ff6600">·</tspan> 99.9% uptime <tspan fill="#ff6600">·</tspan> 5 domains</text>
            </g>

            <rect x="124.5" y="136.5" width="339" height="257" rx="15.5" fill="none" stroke="#ffffff" stroke-opacity="0.12" />
        </g>

        {{-- Deployment success ---------------------------------------- --}}
        <g class="eco-success eco-deploy">
            <rect x="150" y="368" width="104" height="26" rx="13" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.1" />
            <circle cx="164" cy="381" r="7" fill="#ff6600" />
            <path d="M160.6 381l2.5 2.5 4.4-5" fill="none" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
            <text x="177" y="384.6" font-size="7.4" font-weight="600" fill="#1a355d">Deployed</text>
            <circle cx="239" cy="381" r="2" fill="#ff6600" opacity="0.5" />
        </g>

        {{-- AI verification node -------------------------------------- --}}
        <g class="eco-item eco-ai" style="--sx: 16px; --sy: -12px; --sr: 5deg; --order: 4; --fx: 4px; --fy: -3px">
            <g transform="rotate(4 520 120)">
                <circle class="eco-orbit" cx="520" cy="120" r="62" fill="none" stroke="#ff6600" stroke-opacity="0.22" stroke-dasharray="2 7" />
                <rect x="468" y="68" width="104" height="104" rx="26" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.1" />
                <rect x="488" y="88" width="64" height="64" rx="18" fill="url(#ecoNavy)" />
                <path d="M520 100l11 4.1v9.6c0 7.6-4.6 12.5-11 15.3-6.4-2.8-11-7.7-11-15.3v-9.6z" fill="#ffffff" fill-opacity="0.14" stroke="#ffffff" stroke-opacity="0.82" stroke-width="1.4" stroke-linejoin="round" />
                <path d="M514.4 120.6l3.9 3.9 7.2-8.1" fill="none" stroke="#ff6600" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="528" y="132" width="26" height="16" rx="8" fill="url(#ecoOrange)" />
                <text x="541" y="143.2" text-anchor="middle" font-size="7" font-weight="700" fill="#ffffff">AI</text>
                <g>
                    <circle class="eco-success" cx="552" cy="96" r="8.5" fill="#ff6600" stroke="#ffffff" stroke-width="2.4" />
                    <path class="eco-success" d="M548.4 96l2.6 2.6 4.8-5.4" fill="none" stroke="#ffffff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </g>
            <text x="520" y="188" text-anchor="middle" font-size="9" font-weight="700" fill="#1a355d" opacity="0.8">ChatGPT Business</text>
            <text x="520" y="197.6" text-anchor="middle" font-size="6.4" font-weight="700" letter-spacing="0.03em" fill="#ff6600" opacity="0.95">Verified workspace</text>
        </g>

        {{-- Applications dashboard ------------------------------------ --}}
        <g class="eco-item eco-app" style="--sx: 16px; --sy: 8px; --sr: 4deg; --order: 3; --fx: -3px; --fy: 3px">
            <g transform="rotate(1.5 560 278)">
                <rect x="468" y="206" width="184" height="144" rx="16" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.1" />
                <text x="486" y="228" font-size="8" font-weight="700" letter-spacing="0.16em" fill="#1a355d" opacity="0.65">APPLICATIONS</text>
                <circle cx="618" cy="224" r="1.8" fill="#1a355d" opacity="0.18" />
                <circle cx="624" cy="224" r="1.8" fill="#1a355d" opacity="0.18" />
                <circle cx="630" cy="224" r="1.8" fill="#1a355d" opacity="0.18" />
                <text x="486" y="260" class="eco-counter" font-size="24" font-weight="700" fill="#1a355d" data-count-to="100">100</text>
                <text x="516" y="252" font-size="6" fill="#616b78">active builds</text>
                <text x="516" y="261" font-size="6" fill="#ff6600">+3 this quarter</text>
                <g fill="#1a355d" opacity="0.13">
                    <rect x="488" y="302" width="9" height="16" rx="2.5" />
                    <rect x="506" y="294" width="9" height="24" rx="2.5" />
                    <rect x="524" y="306" width="9" height="12" rx="2.5" />
                    <rect x="542" y="288" width="9" height="30" rx="2.5" />
                    <rect x="560" y="298" width="9" height="20" rx="2.5" />
                </g>
                <g fill="#ff6600">
                    <rect x="578" y="282" width="9" height="36" rx="2.5" opacity="0.55" />
                    <rect x="596" y="292" width="9" height="26" rx="2.5" opacity="0.7" />
                    <rect x="614" y="276" width="9" height="42" rx="2.5" />
                </g>
                <path d="M486 318h148" stroke="#1a355d" stroke-opacity="0.1" />
                <text x="486" y="334" font-size="5.1" fill="#616b78">Web <tspan fill="#ff6600">·</tspan> iOS <tspan fill="#ff6600">·</tspan> Android</text>
            </g>
        </g>

        {{-- Mobile application ---------------------------------------- --}}
        <g class="eco-item eco-phone" style="--sx: 14px; --sy: 14px; --sr: 5deg; --order: 5; --fx: 3px; --fy: 2px">
            <g transform="rotate(-3 567 427)">
                <rect x="512" y="334" width="110" height="186" rx="22" fill="url(#ecoNavy)" />
                <rect x="520" y="346" width="94" height="162" rx="15" fill="url(#ecoScreen)" />
                <rect x="553" y="339" width="28" height="4" rx="2" fill="#0e2240" />
                <text x="528" y="357" font-size="4.2" fill="#616b78">9:41</text>
                <rect x="592" y="353" width="12" height="4" rx="1" fill="#1a355d" opacity="0.45" />

                <circle cx="534" cy="370" r="8" fill="url(#ecoOrange)" />
                <text x="534" y="372.5" text-anchor="middle" font-size="6" font-weight="700" fill="#ffffff">W</text>
                <rect x="547" y="365" width="36" height="4" rx="2" fill="#1a355d" opacity="0.75" />
                <rect x="547" y="372" width="24" height="3" rx="1.5" fill="#1a355d" opacity="0.25" />

                <text x="528" y="394" font-size="7.5" font-weight="700" fill="#1a355d">Your digital</text>
                <text x="528" y="404" font-size="7.5" font-weight="700" fill="#1a355d">ecosystem<tspan fill="#ff6600">.</tspan></text>

                <rect x="528" y="412" width="78" height="28" rx="7" fill="url(#ecoNavy)" />
                <circle cx="538" cy="422" r="4" fill="#ff6600" />
                <rect x="547" y="418" width="34" height="3" rx="1.5" fill="#ffffff" opacity="0.8" />
                <rect x="547" y="425" width="24" height="2.5" rx="1" fill="#ffffff" opacity="0.35" />
                <rect x="586" y="418" width="12" height="5" rx="2.5" fill="#ff6600" opacity="0.8" />

                <g>
                    <rect x="528" y="446" width="78" height="12" rx="4" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.09" />
                    <circle cx="535" cy="452" r="2.5" fill="#ff6600" />
                    <rect x="542" y="450" width="32" height="2.5" rx="1" fill="#1a355d" opacity="0.5" />
                    <rect x="542" y="455" width="20" height="2" rx="1" fill="#1a355d" opacity="0.2" />
                    <rect x="596" y="450" width="5" height="5" rx="1.5" fill="#1a355d" opacity="0.15" />
                </g>
                <g>
                    <rect x="528" y="462" width="78" height="12" rx="4" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.09" />
                    <circle cx="535" cy="468" r="2.5" fill="#1a355d" opacity="0.35" />
                    <rect x="542" y="466" width="28" height="2.5" rx="1" fill="#1a355d" opacity="0.5" />
                    <rect x="542" y="471" width="18" height="2" rx="1" fill="#1a355d" opacity="0.2" />
                    <rect x="596" y="466" width="5" height="5" rx="1.5" fill="#1a355d" opacity="0.15" />
                </g>
                <g>
                    <rect x="528" y="478" width="78" height="12" rx="4" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.09" />
                    <circle cx="535" cy="484" r="2.5" fill="#1a355d" opacity="0.35" />
                    <rect x="542" y="482" width="30" height="2.5" rx="1" fill="#1a355d" opacity="0.5" />
                    <rect x="542" y="487" width="16" height="2" rx="1" fill="#1a355d" opacity="0.2" />
                    <rect x="596" y="482" width="5" height="5" rx="1.5" fill="#1a355d" opacity="0.15" />
                </g>

                <rect x="528" y="496" width="78" height="8" rx="4" fill="#1a355d" opacity="0.08" />
                <circle cx="540" cy="500" r="2" fill="#ff6600" />
                <circle cx="560" cy="500" r="2" fill="#1a355d" opacity="0.18" />
                <circle cx="580" cy="500" r="2" fill="#1a355d" opacity="0.18" />
                <circle cx="598" cy="500" r="2" fill="#1a355d" opacity="0.18" />
            </g>
        </g>

        {{-- Cloud hosting --------------------------------------------- --}}
        <g class="eco-item eco-server" style="--sx: -16px; --sy: 12px; --sr: -4deg; --order: 4; --fx: -4px; --fy: 2px">
            <g transform="rotate(-1.5 147 476)">
                <rect x="48" y="414" width="198" height="124" rx="16" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.1" />
                <text x="66" y="437" font-size="8.5" font-weight="700" letter-spacing="0.16em" fill="#1a355d" opacity="0.65">CLOUD HOSTING</text>
                <circle class="eco-led" cx="212" cy="434" r="3" fill="#ff6600" />
                <text x="220" y="436.6" font-size="5.2" fill="#616b78">LIVE</text>

                <g>
                    <rect x="66" y="448" width="162" height="22" rx="5" fill="url(#ecoNavy)" />
                    <circle cx="78" cy="459" r="4" fill="none" stroke="#ffffff" stroke-opacity="0.35" />
                    <path d="M78 455v8M74 459h8" stroke="#ffffff" stroke-opacity="0.25" stroke-width="0.7" />
                    <rect x="90" y="456" width="54" height="2" rx="1" fill="#ffffff" opacity="0.18" />
                    <rect x="90" y="461" width="38" height="2" rx="1" fill="#ffffff" opacity="0.11" />
                    <circle class="eco-led" cx="210" cy="459" r="2.2" fill="#ff6600" />
                    <circle cx="218" cy="459" r="2.2" fill="#f4ebe1" opacity="0.3" />
                </g>
                <g>
                    <rect x="66" y="476" width="162" height="22" rx="5" fill="url(#ecoNavy)" />
                    <circle cx="78" cy="487" r="4" fill="none" stroke="#ffffff" stroke-opacity="0.35" />
                    <path d="M78 483v8M74 487h8" stroke="#ffffff" stroke-opacity="0.25" stroke-width="0.7" />
                    <rect x="90" y="484" width="54" height="2" rx="1" fill="#ffffff" opacity="0.18" />
                    <rect x="90" y="489" width="38" height="2" rx="1" fill="#ffffff" opacity="0.11" />
                    <circle class="eco-led" cx="210" cy="487" r="2.2" fill="#ff6600" />
                    <circle cx="218" cy="487" r="2.2" fill="#f4ebe1" opacity="0.3" />
                </g>
                <g>
                    <rect x="66" y="504" width="162" height="22" rx="5" fill="url(#ecoNavy)" />
                    <circle cx="78" cy="515" r="4" fill="none" stroke="#ffffff" stroke-opacity="0.35" />
                    <path d="M78 511v8M74 515h8" stroke="#ffffff" stroke-opacity="0.25" stroke-width="0.7" />
                    <rect x="90" y="512" width="54" height="2" rx="1" fill="#ffffff" opacity="0.18" />
                    <rect x="90" y="517" width="38" height="2" rx="1" fill="#ffffff" opacity="0.11" />
                    <circle class="eco-led" cx="210" cy="515" r="2.2" fill="#ff6600" />
                    <circle cx="218" cy="515" r="2.2" fill="#f4ebe1" opacity="0.3" />
                </g>

                <text x="66" y="533" font-size="5.8" font-weight="600" fill="#1a355d" opacity="0.6">99.99% UPTIME</text>
                <text x="228" y="533" text-anchor="end" font-size="5.8" fill="#616b78">JHB · CPT</text>
            </g>
        </g>

        {{-- Digital growth -------------------------------------------- --}}
        <g class="eco-item eco-growth" style="--sx: 12px; --sy: 16px; --sr: 3deg; --order: 6; --fx: 3px; --fy: 3px">
            <g transform="rotate(1.5 386 533)">
                <rect x="286" y="476" width="200" height="114" rx="16" fill="#ffffff" stroke="#1a355d" stroke-opacity="0.1" />
                <text x="304" y="500" font-size="8.5" font-weight="700" letter-spacing="0.16em" fill="#1a355d" opacity="0.65">DIGITAL GROWTH</text>
                <text x="304" y="529" class="eco-counter" font-size="22" font-weight="700" fill="#1a355d"><tspan fill="#ff6600">+</tspan><tspan data-count-to="148">148</tspan>%</text>
                <text x="304" y="540" font-size="5.8" fill="#616b78">year on year</text>

                <g fill="#1a355d" opacity="0.09">
                    <rect x="384" y="556" width="8" height="14" rx="2" />
                    <rect x="398" y="548" width="8" height="22" rx="2" />
                    <rect x="412" y="552" width="8" height="18" rx="2" />
                    <rect x="426" y="542" width="8" height="28" rx="2" />
                    <rect x="440" y="546" width="8" height="24" rx="2" />
                    <rect x="454" y="536" width="8" height="34" rx="2" />
                </g>
                <path class="eco-spark" pathLength="1" d="M384 562 C 398 558 404 546 416 548 C 428 550 434 532 446 534 C 456 536 462 520 468 514" fill="none" stroke="url(#ecoOrange)" stroke-width="2.2" stroke-linecap="round" />
                <circle class="eco-success" cx="468" cy="514" r="3.4" fill="#ff6600" stroke="#ffffff" stroke-width="1.5" />
            </g>
        </g>

        {{-- Hub ripples ------------------------------------------------ --}}
        <g class="eco-ripples" fill="none" stroke="#ff6600">
            <circle class="eco-ripple" cx="466" cy="392" r="16" stroke-width="1.4" />
            <circle class="eco-ripple eco-ripple--late" cx="466" cy="392" r="16" stroke-width="1.1" />
        </g>

        {{-- Ecosystem hub --------------------------------------------- --}}
        <g class="eco-hub">
            <circle cx="466" cy="392" r="30" fill="#ff6600" opacity="0.08" />
            <circle class="eco-orbit" cx="466" cy="392" r="22" fill="none" stroke="#ff6600" stroke-opacity="0.35" stroke-dasharray="2 4" />
            <circle cx="466" cy="392" r="14" fill="url(#ecoOrange)" />
            <path d="M466 384l1.9 6.1 6.1 1.9-6.1 1.9-1.9 6.1-1.9-6.1-6.1-1.9 6.1-1.9z" fill="#ffffff" />
            <circle cx="466" cy="362" r="1.5" fill="#ff6600" opacity="0.4" />
            <circle cx="492" cy="392" r="1.5" fill="#ff6600" opacity="0.4" />
            <circle cx="466" cy="422" r="1.5" fill="#ff6600" opacity="0.4" />
            <circle cx="440" cy="392" r="1.5" fill="#ff6600" opacity="0.4" />
        </g>

        {{-- Connection pins ------------------------------------------- --}}
        <g class="eco-pins">
            <circle class="eco-pin" cx="70" cy="224" r="3.4" fill="#ffffff" stroke="#ff6600" stroke-width="1.6" />
            <circle class="eco-pin" cx="246" cy="470" r="3.2" fill="#ffffff" stroke="#1a355d" stroke-width="1.5" />
            <circle class="eco-pin" cx="392" cy="474" r="3.4" fill="#ffffff" stroke="#ff6600" stroke-width="1.6" />
            <circle class="eco-pin" cx="512" cy="490" r="3.2" fill="#ffffff" stroke="#1a355d" stroke-width="1.5" />
            <circle class="eco-pin" cx="556" cy="354" r="3.2" fill="#ffffff" stroke="#1a355d" stroke-width="1.5" />
            <circle class="eco-pin" cx="520" cy="174" r="3.4" fill="#ffffff" stroke="#ff6600" stroke-width="1.6" />
        </g>

        {{-- Quiet brand sparkles -------------------------------------- --}}
        <g fill="#ff6600">
            <path class="eco-twinkle" d="M626 72l1.8 5.2 5.2 1.8-5.2 1.8-1.8 5.2-1.8-5.2-5.2-1.8 5.2-1.8z" opacity="0.4" />
            <path class="eco-twinkle eco-twinkle--late" d="M88 330l1.4 4 4 1.4-4 1.4-1.4 4-1.4-4-4-1.4 4-1.4z" opacity="0.3" />
            <path class="eco-twinkle eco-twinkle--late" d="M336 596l1.2 3.4 3.4 1.2-3.4 1.2-1.2 3.4-1.2-3.4-3.4-1.2 3.4-1.2z" opacity="0.28" />
        </g>
    </svg>
</div>
