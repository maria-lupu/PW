$(function() {
    // === 1. Validare Formular Programări (Folosim ID-ul specific) ===
    $("#form-programare").on("submit", function(event) {
        const $selectServiciu = $("#select-serviciu");
        const $inputData = $("#data");

        if ($selectServiciu.val() === "") {
            alert("Vă rugăm să alegeți un serviciu din listă!");
            event.preventDefault();
            return;
        }

        const dataSelectata = new Date($inputData.val());
        const dataAzi = new Date();
        dataAzi.setHours(0, 0, 0, 0);

        if (dataSelectata < dataAzi) {
            alert("Vă rugăm să alegeți o dată din viitor!");
            event.preventDefault();
            return;
        }
        
        alert("Programarea a fost trimisă cu succes la WolfVet!");
    });

    // === 2. Validare Formular Contact & Chat (Folosim ID-ul specific) ===
    $("#form-contact").on("submit", function(event) {
        const tel = $("#tel-contact").val().trim();
        const specie = $("#select-specie").val();
        const rasa = $("#rasa-animal").val().trim();
        const mesaj = $("#mesaj-chat").val().trim();

        let areErori = false;

        // Validare telefon: acceptăm doar 10 cifre
        const regexTelefon = /^[0-9]{10}$/;
        if (!regexTelefon.test(tel)) {
            alert("Te rugăm să introduci un număr de telefon valid (10 cifre).");
            areErori = true;
        } else if (specie === "") {
            alert("Te rugăm să alegi specia animalului.");
            areErori = true;
        } else if (rasa === "") {
            alert("Te rugăm să introduci rasa animalului.");
            areErori = true;
        } else if (mesaj.length < 10) {
            alert("Te rugăm să descrii problema în cel puțin 10 caractere.");
            areErori = true;
        }

        if (areErori) {
            event.preventDefault();
            return false; 
        }

        alert("Mesajul tău a fost trimis către medicul de gardă WolfVet!");
    });

    // === 3. Liste Dependente (Specie -> Rasă) ===
    $("#select-specie").on("change", function() {
        const specieSelectata = $(this).val();
        const $listaRase = $("#rase-sugerate");
        const $inputRasa = $("#rasa-animal");

        $listaRase.empty(); // jQuery shortcut pentru innerHTML = ""
        $inputRasa.val("");

        if (specieSelectata && DATE_RASE[specieSelectata]) {
            $.each(DATE_RASE[specieSelectata], function(index, rasa) {
                $("<option>").val(rasa).appendTo($listaRase);
            });
            $inputRasa.attr("placeholder", "Alege o rasă de " + specieSelectata + "...");
        } else {
            $inputRasa.attr("placeholder", "Alegeți specia întâi...");
        }
    });

    // === 4. Detalii Serviciu (Preț/Durată) ===
    // $("#select-serviciu").on("change", function() {
    //     const serviciuAles = $(this).val();
    //     const $container = $("#detalii-serviciu");

    //     if (serviciuAles && DATE_SERVICII[serviciuAles]) {
    //         const info = DATE_SERVICII[serviciuAles];
    //         $container.html(`💰 Cost estimat: ${info.pret} | ⏳ Durată: ${info.durata}`).fadeIn();
    //     } else {
    //         $container.empty();
    //     }
    // });
    $("#select-serviciu").on("change", function() {
        const $optiune = $(this).find('option:selected');
        const pret = $optiune.data('pret');
        const durata = $optiune.data('durata');
        const $container = $("#detalii-serviciu");

        if (pret && durata) {
            $container.hide().html(`💰 Cost estimat: ${pret} | ⏳ Durată: ${durata}`).fadeIn();
        } else {
            $container.empty();
        }
    });

    // === 5. Calcul Urgență bazat pe Oră ===
    $("#ora-observatie").on("change", function() {
        const oraProblemaStr = $(this).val();
        if (!oraProblemaStr) return;

        const acum = new Date();
        const oraProblema = new Date();
        const [ore, minute] = oraProblemaStr.split(":");
        oraProblema.setHours(ore, minute, 0, 0);

        if (oraProblema > acum) oraProblema.setDate(oraProblema.getDate() - 1);

        const diferentaOre = (acum - oraProblema) / (1000 * 60 * 60);
        let text = "", culoare = "";

        if (diferentaOre <= 5) { text = "SCAZUTĂ"; culoare = "#2ecc71"; }
        else if (diferentaOre <= 10) { text = "MEDIE"; culoare = "#f1c40f"; }
        else { text = "URGENTĂ"; culoare = "#e74c3c"; }

        $("#afisare-urgenta").text(text).css({
            "background-color": culoare,
            "color": culoare === "#f1c40f" ? "black" : "white"
        }).show();
        $("#input-urgenta-invizibil").val(text);
    });

    // === 6. Carusel WolfVet ===
    let indexSlideCurent = 0;
    window.schimbaSlide = function(directie) { // Păstrăm funcția globală pentru butoanele inline
        if (!$("#slide-carusel").length) return;
        
        indexSlideCurent = (indexSlideCurent + directie + DATE_CARUSEL.length) % DATE_CARUSEL.length;
        const date = DATE_CARUSEL[indexSlideCurent];

        $("#slide-carusel").css("background-image", `url('${date.imagine}')`);
        $("#link-carusel").attr("href", date.link);
        $("#text-carusel").text(date.text);
        $(".punct").removeClass("activ").eq(indexSlideCurent).addClass("activ");
    };

    if ($("#slide-carusel").length) {
        schimbaSlide(0);
        setInterval(() => schimbaSlide(1), 3000);
    }

    // // === 7. Sortare Tabel Recomandări (Folosind câmpul 'nivel') ===
    // let ordineRecDesc = true;

    // window.sorteazaRecomandari = function(criteriu) {
    //     if (typeof RECOMANDARI_REX === 'undefined' || !RECOMANDARI_REX.length) return;

    //     RECOMANDARI_REX.sort((a, b) => {
    //         let valA, valB;

    //         if (criteriu === 'urgenta') {
    //             // Folosim direct 'nivel' (1, 2, 3) pentru o sortare matematică sigură
    //             valA = a.nivel;
    //             valB = b.nivel;
    //             return ordineRecDesc ? (valB - valA) : (valA - valB);
    //         } else {
    //             // Pentru restul (tip, detalii), sortăm alfabetic
    //             valA = (a[criteriu] || "").toString().toLowerCase();
    //             valB = (b[criteriu] || "").toString().toLowerCase();
    //             return ordineRecDesc ? valB.localeCompare(valA) : valA.localeCompare(valB);
    //         }
    //     });

    //     ordineRecDesc = !ordineRecDesc;

    //     const $corp = $("#corp-recomandari").empty();
    //     $.each(RECOMANDARI_REX, function(i, rec) {
    //         // Generăm clasa CSS fără diacritice pentru culori (ex: status-scazuta)
    //         let clasaStatus = rec.urgenta.toLowerCase().replace(/ă/g, 'a').replace(/â/g, 'a').replace(/\s/g, '-');
            
    //         $corp.append(`
    //             <tr>
    //                 <td>${rec.tip}</td>
    //                 <td>${rec.detalii}</td>
    //                 <td class="status-${clasaStatus}">${rec.urgenta}</td>
    //             </tr>
    //         `);
    //     });
    // };

    // // Punem totul în funcțiune
    // $(document).ready(function() {
    //     if ($("#corp-recomandari").length) {
    //         sorteazaRecomandari('urgenta'); 
    //     }

    //     $(document).on("click", "#header-urgenta", function() {
    //         sorteazaRecomandari('urgenta');
    //     });
    // });
    
    // // === 8. Sortare Tabel Istoric ===
    // let dateIstoricLucru = typeof DATE_ISTORIC !== 'undefined' ? [...DATE_ISTORIC] : [];

    // function randeazaIstoricVertical() {
    //     const $corp = $("#corp-istoric-vertical");
    //     if (!$corp.length) return;

    //     // Generăm rândurile. Fiecare valoare primește un index de coloană
    //     let htmlData = `<tr><td class="header-sort" data-criteriu="data">Data Vizitei </td>` + 
    //                    dateIstoricLucru.map(i => `<td>${i.data}</td>`).join("") + `</tr>`;
                       
    //     let htmlServ = `<tr><td class="header-sort" data-criteriu="serviciu">Serviciu </td>` + 
    //                    dateIstoricLucru.map(i => `<td>${i.serviciu}</td>`).join("") + `</tr>`;
                       
    //     let htmlCost = `<tr><td class="header-sort" data-criteriu="cost">Cost (RON) </td>` + 
    //                    dateIstoricLucru.map(i => `<td>${i.cost}</td>`).join("") + `</tr>`;
                       
    //     let htmlMed  = `<tr><td class="header-sort" data-criteriu="medic">Medic </td>` + 
    //                    dateIstoricLucru.map(i => `<td>${i.medic}</td>`).join("") + `</tr>`;

    //     $corp.html(htmlData + htmlServ + htmlCost + htmlMed);
    // }

    // // Folosim delegarea evenimentelor pentru click pe header
    // $(document).on("click", ".header-sort", function() {
    //     const criteriu = $(this).data("criteriu");
        
    //     dateIstoricLucru.sort((a, b) => {
    //         let valA = a[criteriu];
    //         let valB = b[criteriu];
            
    //         // Dacă e cost, comparăm numere, altfel text
    //         return (typeof valA === 'number') ? valA - valB : valA.localeCompare(valB);
    //     });

    //     randeazaIstoricVertical();
    // });

    // $(document).ready(function() {
    //     randeazaIstoricVertical();
    // });

    // === 9. Liste Colapsabile (Metoda jQuery Slide cu fix pentru propagare) ===
    if ($("#lista-servicii-colapsabila").length) {
        $.each(DATE_SERVICII_WOLFVET, function(i, item) {
            const $li = $("<li>").addClass("categorie-item").text(item.categorie);
            const $ol = $("<ol>").addClass("sublista-servicii").hide();

            $.each(item.detalii, (j, det) => $("<li>").text(det).appendTo($ol));
            
            // Adăugăm un container pentru simbolul +/- ca să-l controlăm mai ușor
            const $simbol = $("<span>").addClass("simbol-toggle").text("+");
            $li.append($simbol).append($ol);

            $li.on("click", function(e) {
                // Verificăm dacă am apăsat pe LI sau pe textul categoriei, nu pe sublistă
                if ($(e.target).closest(".sublista-servicii").length === 0) {
                    const $lista = $(this).find(".sublista-servicii");
                    
                    $lista.slideToggle();
                    $(this).toggleClass("activ");

                    // Schimbăm simbolul vizual
                    const esteDeschis = $(this).hasClass("activ");
                    $(this).find(".simbol-toggle").text(esteDeschis ? "-" : "+");
                }
            });

            // Oprim propagarea click-ului din interiorul sublistei spre părinte
            $ol.on("click", function(e) {
                e.stopPropagation();
            });

            $li.appendTo("#lista-servicii-colapsabila");
        });
    }

    // === 10. Calculator Vârstă Omenească ===
    window.calculeazaVarstaOmeneasca = function() {
        const specie = $("#specie-animal").val();
        const talie = $("#talie-animal").val();
        const varsta = parseInt($("#varsta-reala").val());
        let aniOmenesti = (varsta === 1) ? 15 : (varsta === 2) ? 24 : 24 + (varsta - 2) * (specie === "pisica" ? 4 : (talie === "mica" ? 4 : talie === "medie" ? 5 : 6));

        $("#rezultat-varsta").html(`Prietenul are <span>${aniOmenesti} ani</span>!`).fadeIn();
    };
});


