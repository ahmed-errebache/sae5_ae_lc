import { Controller } from '@hotwired/stimulus';
import L from 'leaflet';
import 'leaflet/dist/leaflet.min.css';

// Couleur des points selon la catégorie du dépôt (les mêmes que la légende dans app.css)
const COULEURS = {
    jardin: '#16301F',
    public: '#2E6FA8',
    reserve: '#E08A2E',
};

/*
 * Carte des points de dépôt, dessinée avec la bibliothèque Leaflet.
 *
 * Le fond de carte vient du serveur public d'OpenStreetMap, dont l'usage est limité :
 * il faudra un serveur dédié si l'application est ouverte à beaucoup de visiteurs.
 */
export default class extends Controller {
    // Les dépôts envoyés par le template, dans data-carte-depots-value
    static values = { depots: Array };

    // Appelée par Stimulus quand la carte apparaît dans la page
    connect() {
        this.map = L.map(this.element);

        this.afficherFond();
        this.afficherDepots();
        this.cadrer();
    }

    // Appelée par Stimulus quand la carte disparaît de la page
    disconnect() {
        this.map.remove();
    }

    // Le fond de carte est fait d'images carrées : {z} est le niveau de zoom, {x} et {y} la position
    afficherFond() {
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; contributeurs OpenStreetMap',
        }).addTo(this.map);
    }

    // Un point de couleur par dépôt, avec une bulle d'information au clic
    afficherDepots() {
        this.depotsValue.forEach((depot) => {
            const point = L.circleMarker([depot.lat, depot.lng], {
                radius: depot.categorie === 'jardin' ? 13 : 10,
                color: '#ffffff',
                weight: 3,
                fillColor: COULEURS[depot.categorie] ?? '#666666',
                fillOpacity: 1,
            });

            point.addTo(this.map);
            point.bindPopup(this.creerBulle(depot));
        });
    }

    // Ajuste le zoom pour voir tous les dépôts, ou montre Saint-Dié s'il n'y en a aucun
    cadrer() {
        const positions = this.depotsValue.map((depot) => [depot.lat, depot.lng]);

        if (positions.length > 0) {
            this.map.fitBounds(positions, { padding: [40, 40] });
        } else {
            this.map.setView([48.2846, 6.9492], 13);
        }
    }

    // Contenu de la bulle : nom, adresse, puis créneaux, mention et « COMPLET » si besoin.
    // Les textes sont ajoutés comme du texte, jamais comme du HTML : un nom de dépôt
    // ne peut donc pas introduire de code dans la page.
    creerBulle(depot) {
        const bulle = document.createElement('div');

        const nom = document.createElement('strong');
        nom.textContent = depot.nom;
        bulle.append(nom, document.createElement('br'), depot.adresse);

        // Le jardin n'a pas de créneau de retrait
        if (depot.creneaux) {
            bulle.append(document.createElement('br'), depot.creneaux);
        }

        if (depot.mention) {
            const mention = document.createElement('em');
            mention.textContent = depot.mention;
            bulle.append(document.createElement('br'), mention);
        }

        if (depot.complet) {
            bulle.append(document.createElement('br'), 'COMPLET');
        }

        return bulle;
    }
}
