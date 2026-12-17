document.addEventListener("DOMContentLoaded", function () {
    // Evitar que el script se ejecute en el editor de WordPress y rompa la vista
    if (document.body.classList.contains('wp-admin') || document.body.classList.contains('block-editor-iframe__body') || document.querySelector('.editor-styles-wrapper')) {
        return;
    }

    // Interceptamos la inicialización del Slider una vez que carga
    const checkSwiper = setInterval(() => {
        const sliderContainer = document.querySelector('.soluciones-box .swiper-container') || document.querySelector('.soluciones-box .swiper');

        if (sliderContainer && sliderContainer.swiper) {
            clearInterval(checkSwiper);
            const mySwiper = sliderContainer.swiper;

            // Ajustamos los parámetros del layout Responsive para que muestre 3 elementos en Desktop, 2 en 1300px y 1 en Mobile
            mySwiper.params.breakpoints = {
                1300: { slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 20 },
                1025: { slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 20 },
                0: { slidesPerView: 1, slidesPerGroup: 1, spaceBetween: 10 }
            };

            // Habilitamos el loop y forzamos a que complete los grupos para evitar huecos vacíos al final
            mySwiper.params.loop = true;
            mySwiper.params.loopFillGroupWithBlank = true;

            // Forzar suficientes clones para que el loop no falle al ir de 3 en 3
            mySwiper.params.loopAdditionalSlides = 3;
            mySwiper.params.loopedSlides = 6; // Suficientes para cubrir el área visible y la siguiente

            // Estabilización extra
            mySwiper.params.observer = true;
            mySwiper.params.observeParents = true;
            mySwiper.params.watchSlidesProgress = true;

            // Creamos de nuevo el entorno de loop para el Swiper y actualizamos su estructura gráfica
            mySwiper.loopDestroy(); // Limpiamos clones viejos antes de recrear
            mySwiper.loopCreate();
            mySwiper.update();

            // Ejecutamos la igualación de alturas después de que Swiper esté listo
            if (typeof equalizeSolucionesHeights === 'function') {
                setTimeout(equalizeSolucionesHeights, 300);
            }
        }
    }, 500); // Verifica cada medio segundo si el swiper está listo

    // Cierra el verificador si sigue después de 7 segundos
    setTimeout(() => clearInterval(checkSwiper), 7000);

    // HEADER SCROLL & MOBILE MENU
    const header = document.querySelector('.main-header');
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const navigation = document.querySelector('.main-navigation');

    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', (e) => {
            e.preventDefault();
            menuToggle.classList.toggle('open');
            navigation.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        });
    }

    const navLinks = document.querySelectorAll('.nav-menu li a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navigation.classList.contains('active')) {
                menuToggle.classList.remove('open');
                navigation.classList.remove('active');
                document.body.classList.remove('no-scroll');
            }
        });
    });

    // FAQ Accordion
    const questions = document.querySelectorAll('.se-content-minbox');

    // Hide all answers initially (so they stay visible in the WP editor)
    document.querySelectorAll('.se-content-minbox-r').forEach(ans => {
        ans.style.display = 'none';
    });

    questions.forEach(q => {
        const answer = q.nextElementSibling;

        // Verificar si es una pregunta frecuente (si tiene una respuesta al lado)
        if (answer && answer.classList.contains('se-content-minbox-r')) {
            // Add plus icon via class
            q.classList.add('accordion-ready');

            q.addEventListener('click', function () {
                this.classList.toggle('active');
                if (answer.style.display === 'none' || answer.style.display === '') {
                    answer.style.display = 'block';
                    answer.style.animation = 'fadeIn 0.3s ease-in-out';
                } else {
                    answer.style.display = 'none';
                }
            });
        }
    });

    // Main Tabs Titles & Mobile Accordion Logic
    // Select ONLY the actual tabs, not any injected content panels from Spectra's mobile responsive mode
    const tabsWrapper = document.querySelector('.se-box-content .uagb-tabs__panel') || document.querySelector('.se-box-content .wp-block-spectra-tabs-child-tab-wrapper');
    let allTabs = [];
    if (tabsWrapper) {
        allTabs = Array.from(tabsWrapper.children).filter(el => {
            const text = el.innerText || el.textContent || '';
            if (text.trim() === '') return false; // Ignore empty injected elements

            return el.classList.contains('uagb-tab') ||
                el.classList.contains('wp-block-spectra-tabs-child-tab-trigger') ||
                el.classList.contains('wp-block-spectra-tabs-child-tab-button') ||
                (el.getAttribute('role') === 'tab');
        });
    }

    let currentMainTitle = null;

    allTabs.forEach(tab => {
        const text = tab.innerText || tab.textContent || '';
        const isMainTitle = tab.classList.contains('se-btn-selector-dark') ||
            text.trim() === 'Licencias y trámites' ||
            text.trim() === 'Diseños y consultoría' ||
            text.trim() === 'Estudios técnicos y otros' ||
            text.trim() === 'Pedagogía';

        if (isMainTitle) {
            tab.classList.add('is-main-title');
            currentMainTitle = tab;
        } else if (currentMainTitle) {
            tab.classList.add('is-sub-title');
        }
    });

    // Event delegation on the document to capture both touch and click events before Spectra can block them
    let lastInteractionTime = 0;

    const handleAccordionInteraction = function (e) {
        if (!window.matchMedia('(max-width: 1024px)').matches) return;

        try {
            const mainTitle = e.target.closest('.is-main-title');
            if (mainTitle) {
                // Prevent double-firing if both touchend and click are registered by the browser
                const now = Date.now();
                if (now - lastInteractionTime < 300) return;
                lastInteractionTime = now;

                // Block Spectra's native mobile accordion logic
                e.stopImmediatePropagation();
                e.stopPropagation();

                // Only preventDefault on actual clicks to avoid Passive Event Listener errors on mobile
                if (e.type === 'click' && e.cancelable) {
                    e.preventDefault();
                }

                mainTitle.classList.toggle('mobile-menu-open');
                const isOpen = mainTitle.classList.contains('mobile-menu-open');

                // Self-healing: Get current DOM elements dynamically in case Spectra re-rendered the tabs
                const wrapper = mainTitle.parentElement;
                if (wrapper) {
                    const currentTabs = Array.from(wrapper.children).filter(el => {
                        const text = el.innerText || el.textContent || '';
                        return text.trim() !== '';
                    });

                    const currentIndex = currentTabs.indexOf(mainTitle);
                    if (currentIndex !== -1) {
                        for (let i = currentIndex + 1; i < currentTabs.length; i++) {
                            const nextTab = currentTabs[i];
                            const text = (nextTab.innerText || nextTab.textContent || '').trim();
                            // Stop if we hit the next main title
                            if (nextTab.classList.contains('is-main-title') || nextTab.classList.contains('se-btn-selector-dark') ||
                                ['Licencias y trámites', 'Diseños y consultoría', 'Estudios técnicos y otros', 'Pedagogía'].includes(text)) {
                                break;
                            }

                            // Re-apply sub-title class just in case it was lost during a Spectra re-render
                            if (!nextTab.classList.contains('is-sub-title')) {
                                nextTab.classList.add('is-sub-title');
                            }

                            if (isOpen) {
                                nextTab.classList.add('show-mobile-item');
                                nextTab.style.setProperty('display', 'flex', 'important');
                                nextTab.style.setProperty('opacity', '1', 'important');
                                nextTab.style.setProperty('visibility', 'visible', 'important');
                                nextTab.style.setProperty('height', 'auto', 'important');
                            } else {
                                nextTab.classList.remove('show-mobile-item');
                                nextTab.style.removeProperty('display');
                                nextTab.style.removeProperty('opacity');
                                nextTab.style.removeProperty('visibility');
                                nextTab.style.removeProperty('height');
                            }
                        }
                    }
                }
            }

            // Check if a sub title was clicked
            const subTitle = e.target.closest('.is-sub-title');
            if (subTitle) {
                // Prevent Spectra from hiding the sub-option when it becomes active
                setTimeout(() => {
                    if (window.matchMedia('(max-width: 1024px)').matches) {
                        subTitle.classList.add('show-mobile-item');
                        subTitle.style.setProperty('display', 'flex', 'important');
                        subTitle.style.setProperty('opacity', '1', 'important');
                        subTitle.style.setProperty('visibility', 'visible', 'important');
                        subTitle.style.setProperty('height', 'auto', 'important');
                    }
                }, 50);
            }
        } catch (err) {
            console.error("Accordion Interaction Error:", err);
        }
    };

    // Attach to document in capture phase, with passive: false to safely allow event manipulation
    document.addEventListener('touchend', handleAccordionInteraction, { capture: true, passive: false });
    document.addEventListener('click', handleAccordionInteraction, { capture: true, passive: false });

    function handleResponsiveTabs() {
        const isMobile = window.matchMedia('(max-width: 1024px)').matches;
        // Layout manipulations for mobile are now completely handled by micss.css 
        // to prevent wiping out Spectra's inline desktop configurations.

        // Use document.querySelectorAll to find current tabs, ignoring cached allTabs
        const currentMainTitles = document.querySelectorAll('.is-main-title');

        currentMainTitles.forEach(tab => {
            if (isMobile) {
                tab.style.setProperty('pointer-events', 'auto', 'important');
                tab.style.setProperty('cursor', 'pointer', 'important');
            } else {
                tab.style.setProperty('pointer-events', 'none', 'important');
                tab.style.setProperty('cursor', 'default', 'important');
                tab.classList.remove('mobile-menu-open');
            }
        });

        if (!isMobile) {
            const currentSubTitles = document.querySelectorAll('.is-sub-title');
            currentSubTitles.forEach(tab => {
                tab.classList.remove('show-mobile-item');
                tab.style.removeProperty('display');
                tab.style.removeProperty('opacity');
                tab.style.removeProperty('visibility');
                tab.style.removeProperty('height');
            });
        }
    }

    // --- NUEVO: FUNCIONALIDAD DE CARRUSEL EN MÓVIL ---
    function initCardSliders() {
        const containers = document.querySelectorAll('.se-content-cards-g, .se-content-cards-b');
        const isMobile = window.matchMedia('(max-width: 1024px)').matches;

        containers.forEach(container => {
            if (isMobile) {
                if (!container.classList.contains('mobile-slider')) {
                    container.classList.add('mobile-slider');

                    // Lógica de arrastre con mouse (Drag-to-scroll)
                    let isDown = false;
                    let startX;
                    let scrollLeft;

                    container.addEventListener('mousedown', (e) => {
                        isDown = true;
                        container.classList.add('active-dragging');
                        startX = e.pageX - container.offsetLeft;
                        scrollLeft = container.scrollLeft;
                    });

                    container.addEventListener('mouseleave', () => {
                        isDown = false;
                        container.classList.remove('active-dragging');
                    });

                    container.addEventListener('mouseup', () => {
                        isDown = false;
                        container.classList.remove('active-dragging');
                    });

                    container.addEventListener('mousemove', (e) => {
                        if (!isDown) return;
                        e.preventDefault();
                        const x = e.pageX - container.offsetLeft;
                        const walk = (x - startX) * 2;
                        container.scrollLeft = scrollLeft - walk;
                    });

                    // Feedback visual para touch
                    container.addEventListener('touchstart', () => {
                        container.classList.add('active-dragging');
                    }, { passive: true });

                    container.addEventListener('touchend', () => {
                        container.classList.remove('active-dragging');
                    }, { passive: true });
                }
            } else {
                container.classList.remove('mobile-slider');
                container.classList.remove('active-dragging');
            }
        });
    }

    initCardSliders();
    window.addEventListener('resize', initCardSliders);

    handleResponsiveTabs();
    window.addEventListener('resize', handleResponsiveTabs);

    // --- NUEVO: ESTABLECER COLOMBIA COMO PAÍS POR DEFECTO EN EL FORMULARIO ---
    const setColombiaDefault = () => {
        const phoneInput = document.querySelector('.srfm-form-container input[type="tel"]');
        if (!phoneInput) return false;

        // 1. Intentar vía API oficial si está disponible
        if (window.intlTelInputGlobals) {
            const iti = window.intlTelInputGlobals.getInstance(phoneInput);
            if (iti) {
                iti.setCountry("co");
                return true;
            }
        }

        // 2. Fallback: Simulación de click si la API no responde
        const selectedFlag = document.querySelector('.srfm-form-container .iti__selected-flag');
        if (selectedFlag) {
            const currentTitle = selectedFlag.getAttribute('title') || '';
            const isColombia = currentTitle.toLowerCase().includes('colombia') || selectedFlag.querySelector('.iti__co');

            if (!isColombia) {
                selectedFlag.click();
                setTimeout(() => {
                    const coOption = document.querySelector('.iti__country[data-country-code="co"]');
                    if (coOption) {
                        coOption.click();
                    } else {
                        document.body.click();
                    }
                }, 150);
                return true;
            }
            return true;
        }
        return false;
    };

    // --- ALINEAR CONTENIDO EN SECCIÓN "CINCO RAZONES" ---
    function fixContentFiveAlignment() {
        // 1. El inner-wrapper directo de .razones-box-content-five controla el grid de 4 col de Spectra.
        //    Lo forzamos a flex-row para que los 5 items queden en una sola fila.
        const outerBox = document.querySelector('.razones-box-content-five');
        if (outerBox) {
            const outerWrap = outerBox.querySelector(':scope > .uagb-container-inner-blocks-wrap');
            if (outerWrap) {
                outerWrap.style.setProperty('display', 'flex', 'important');
                outerWrap.style.setProperty('flex-direction', 'row', 'important');
                outerWrap.style.setProperty('align-items', 'stretch', 'important');
                outerWrap.style.setProperty('flex-wrap', 'nowrap', 'important');
                outerWrap.style.setProperty('width', '100%', 'important');
            }
        }

        // 2. Cada .content-five tiene su propio inner-wrapper con justify-content: center de Spectra.
        //    Lo reemplazamos por flex-start (top) para que el icono siempre arranque arriba.
        document.querySelectorAll('.content-five').forEach(item => {
            const innerWrap = item.querySelector(':scope > .uagb-container-inner-blocks-wrap');
            if (innerWrap) {
                innerWrap.style.setProperty('display', 'flex', 'important');
                innerWrap.style.setProperty('flex-direction', 'column', 'important');
                innerWrap.style.setProperty('justify-content', 'flex-start', 'important');
                innerWrap.style.setProperty('align-items', 'flex-start', 'important');
                innerWrap.style.setProperty('height', '100%', 'important');
                innerWrap.style.setProperty('width', '100%', 'important');
            }
        });

        // 3. Área del icono: altura fija uniforme para que los títulos arranquen a la misma altura.
        document.querySelectorAll('.content-five-img').forEach(fig => {
            fig.style.setProperty('height', '80px', 'important');
            fig.style.setProperty('min-height', '80px', 'important');
            fig.style.setProperty('max-height', '80px', 'important');
            fig.style.setProperty('display', 'flex', 'important');
            fig.style.setProperty('align-items', 'center', 'important');
            fig.style.setProperty('overflow', 'hidden', 'important');
            fig.style.setProperty('margin', '0', 'important');
            fig.style.setProperty('padding', '0', 'important');
            fig.style.setProperty('flex-shrink', '0', 'important');
        });

        // 4. Imágenes de icono: tamaño uniforme.
        document.querySelectorAll('.content-five-img img').forEach(img => {
            img.style.setProperty('height', '58px', 'important');
            img.style.setProperty('width', 'auto', 'important');
            img.style.setProperty('max-height', '58px', 'important');
            img.style.setProperty('object-fit', 'contain', 'important');
        });
    }

    // Ejecutar en múltiples momentos para cubrir la inicialización tardía de Spectra
    [0, 400, 1000, 2500].forEach(d => setTimeout(fixContentFiveAlignment, d));
    window.addEventListener('load', fixContentFiveAlignment);
    window.addEventListener('resize', fixContentFiveAlignment);

    // --- PUNTOS DE PAGINACIÓN PARA EL SCROLL DE "CINCO RAZONES" EN MOBILE ---
    function initRazonesDots() {
        const track = document.querySelector('.razones-box-content-five');
        const items = document.querySelectorAll('.content-five');
        const isMobile = window.matchMedia('(max-width: 768px)').matches;

        // Eliminar dots previos para no duplicar
        document.querySelectorAll('.razones-five-dots').forEach(el => el.remove());

        if (!track || items.length === 0 || !isMobile) return;

        // Crear contenedor de dots
        const dotsContainer = document.createElement('div');
        dotsContainer.className = 'razones-five-dots';

        const dots = [];
        items.forEach((item, i) => {
            const dot = document.createElement('span');
            dot.className = 'razones-five-dot' + (i === 0 ? ' active' : '');
            // Clic en punto → scroll a ese ítem
            dot.addEventListener('click', () => {
                track.scrollTo({ left: item.offsetLeft - track.offsetLeft, behavior: 'smooth' });
            });
            dots.push(dot);
            dotsContainer.appendChild(dot);
        });

        // Insertar dots justo después del scroll container
        track.insertAdjacentElement('afterend', dotsContainer);

        // Actualizar punto activo al hacer scroll
        track.addEventListener('scroll', () => {
            const itemWidth = track.scrollWidth / items.length;
            const activeIndex = Math.min(
                Math.round(track.scrollLeft / itemWidth),
                items.length - 1
            );
            dots.forEach((dot, i) => dot.classList.toggle('active', i === activeIndex));
        }, { passive: true });
    }

    initRazonesDots();
    window.addEventListener('load', initRazonesDots);
    window.addEventListener('resize', initRazonesDots);
    setTimeout(initRazonesDots, 800);

    // --- NUEVO: IGUALAR ALTURAS DE TARJETAS EN SOLUCIONES ---
    function equalizeSolucionesHeights() {
        const whiteBoxes = document.querySelectorAll('.soluciones-box .slide-box-content');
        if (whiteBoxes.length === 0) return;

        // Resetear alturas previas para recalcular
        whiteBoxes.forEach(box => box.style.height = 'auto');

        // Encontrar la altura máxima
        let maxHeight = 0;
        whiteBoxes.forEach(box => {
            const height = box.offsetHeight;
            if (height > maxHeight) maxHeight = height;
        });

        // Aplicar la altura máxima a todas
        if (maxHeight > 0) {
            whiteBoxes.forEach(box => {
                box.style.setProperty('height', maxHeight + 'px', 'important');
            });
        }
    }

    // Ejecutar inmediatamente y con delays
    equalizeSolucionesHeights();
    window.addEventListener('resize', equalizeSolucionesHeights);
    setTimeout(equalizeSolucionesHeights, 1000);
    setTimeout(equalizeSolucionesHeights, 3000);

    // --- NUEVO: LIMITAR PROYECTOS EN HOME A MÁXIMO 4 ---
    function limitPortfolioProjects() {
        // Solo afectamos a la sección de proyectos que tiene la clase .proyectos-box (Home)
        const portfolioGrids = document.querySelectorAll('.proyectos-box .grid-proyectos');

        portfolioGrids.forEach(grid => {
            const projects = grid.querySelectorAll('.card-proyecto');
            projects.forEach((project, index) => {
                // Si el índice es 4 o mayor, ocultamos el proyecto
                if (index >= 4) {
                    project.style.setProperty('display', 'none', 'important');
                }
            });
        });
    }

    // Ejecutar inmediatamente
    limitPortfolioProjects();

    // También ejecutamos con un pequeño delay por si Spectra tarda en renderizar los bloques
    setTimeout(limitPortfolioProjects, 500);
    setTimeout(limitPortfolioProjects, 2000);

    // --- PROYECTOS: SLIDER EN MOBILE (≤500px) ---
    function initProyectosSlider() {
        const isMobile = window.matchMedia('(max-width: 500px)').matches;

        // Eliminar navs anteriores para no duplicar
        document.querySelectorAll('.proyectos-slider-nav').forEach(el => el.remove());

        const grids = document.querySelectorAll('.proyectos-box .grid-proyectos');

        grids.forEach(function (grid) {
            if (!isMobile) {
                grid.classList.remove('is-slider');
                grid.querySelectorAll('.card-proyecto').forEach(c => c.classList.remove('slide-current'));
                return;
            }

            // Solo cards que NO están ocultas por limitPortfolioProjects (sin inline display:none)
            const cards = Array.from(grid.querySelectorAll('.card-proyecto'))
                .filter(c => c.style.display !== 'none');

            if (cards.length === 0) return;

            // Limpiar estado anterior para evitar múltiples slide-current activas
            grid.querySelectorAll('.card-proyecto').forEach(c => c.classList.remove('slide-current'));

            grid.classList.add('is-slider');

            let current = 0;

            // Crear navegación: [prev] [dots] [next]
            const nav = document.createElement('div');
            nav.className = 'proyectos-slider-nav';

            const prevBtn = document.createElement('button');
            prevBtn.className = 'proyectos-slider-btn prev';
            prevBtn.setAttribute('aria-label', 'Proyecto anterior');

            const dotsWrap = document.createElement('div');
            dotsWrap.className = 'proyectos-slider-dots';

            const dots = [];
            cards.forEach(function (_, i) {
                const dot = document.createElement('span');
                dot.className = 'proyectos-slider-dot' + (i === 0 ? ' active' : '');
                dot.addEventListener('click', function () { goTo(i); });
                dots.push(dot);
                dotsWrap.appendChild(dot);
            });

            const nextBtn = document.createElement('button');
            nextBtn.className = 'proyectos-slider-btn next';
            nextBtn.setAttribute('aria-label', 'Proyecto siguiente');

            function goTo(index) {
                cards[current].classList.remove('slide-current');
                dots[current].classList.remove('active');
                current = (index + cards.length) % cards.length;
                cards[current].classList.add('slide-current');
                dots[current].classList.add('active');
            }

            // Mostrar la primera card
            cards[0].classList.add('slide-current');

            prevBtn.addEventListener('click', function () { goTo(current - 1); });
            nextBtn.addEventListener('click', function () { goTo(current + 1); });

            // Soporte de swipe táctil
            var touchStartX = 0;
            grid.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].clientX;
            }, { passive: true });
            grid.addEventListener('touchend', function (e) {
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) goTo(diff > 0 ? current + 1 : current - 1);
            }, { passive: true });

            nav.appendChild(prevBtn);
            nav.appendChild(dotsWrap);
            nav.appendChild(nextBtn);

            grid.insertAdjacentElement('afterend', nav);
        });
    }

    // Re-inicializar al cambiar de tab de proyectos
    document.querySelectorAll('.proyecto-eleccion').forEach(function (btn) {
        btn.addEventListener('click', function () { setTimeout(initProyectosSlider, 150); });
    });

    // Ejecutar después de limitPortfolioProjects para que el filtro sea correcto
    initProyectosSlider();
    window.addEventListener('resize', initProyectosSlider);
    setTimeout(initProyectosSlider, 600);
    setTimeout(initProyectosSlider, 2500);

    const checkIti = setInterval(() => {
        if (setColombiaDefault()) clearInterval(checkIti);
    }, 1000);
    setTimeout(() => clearInterval(checkIti), 10000);

    // --- FULL-BLEED EN MOBILE: mide el offset real y aplica corrección exacta ---
    function applyFullBleed(selector, breakpoint) {
        breakpoint = breakpoint || 768;
        const el = document.querySelector(selector);
        if (!el) return;

        // En desktop: limpiar siempre los estilos inline para no romper el layout
        if (!window.matchMedia('(max-width: ' + breakpoint + 'px)').matches) {
            el.style.removeProperty('margin-left');
            el.style.removeProperty('margin-right');
            el.style.removeProperty('width');
            el.style.removeProperty('max-width');
            el.style.removeProperty('padding-left');
            el.style.removeProperty('padding-right');
            return;
        }

        // Reset previo para medir desde el estado natural
        el.style.removeProperty('margin-left');
        el.style.removeProperty('width');
        el.style.removeProperty('max-width');

        const rect = el.getBoundingClientRect();
        const leftOffset = rect.left;

        if (leftOffset <= 1) return;

        el.style.setProperty('margin-left', `-${leftOffset}px`, 'important');
        el.style.setProperty('width', '100vw', 'important');
        el.style.setProperty('max-width', '100vw', 'important');
        el.style.setProperty('padding-left', '0', 'important');
        el.style.setProperty('padding-right', '0', 'important');
    }

    function runFullBleed() {
        applyFullBleed('.razones-box');
        applyFullBleed('.ba-content');
        applyFullBleed('.n-consulta-content', 500);
    }

    runFullBleed();
    window.addEventListener('load', runFullBleed);
    window.addEventListener('resize', runFullBleed);
    setTimeout(runFullBleed, 600);
    setTimeout(runFullBleed, 1800);

    // --- CHECKBOX AMARILLO AL MARCAR ---
    function initCheckboxStyles() {
        document.querySelectorAll('.srfm-form-container input[type="checkbox"]').forEach(function (input) {
            var span = null;
            var el = input.nextElementSibling;
            while (el) {
                if (el.classList && el.classList.contains('srfm-span-wrap')) { span = el; break; }
                el = el.nextElementSibling;
            }
            if (!span) {
                var label = input.closest('label');
                if (label) span = label.querySelector('.srfm-span-wrap');
            }
            if (!span) span = input.parentElement && input.parentElement.querySelector('.srfm-span-wrap');
            if (!span) return;

            function update() {
                if (input.checked) {
                    span.classList.add('cb-amarillo');
                } else {
                    span.classList.remove('cb-amarillo');
                }
            }
            input.addEventListener('change', update);
            update();
        });
    }
    [0, 800, 2000].forEach(function (d) { setTimeout(initCheckboxStyles, d); });

});
