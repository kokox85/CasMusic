# Base de données - École de Musique Mille & Une Notes

## Vue d'ensemble

Cette base de données gère les inscriptions des élèves à l'école de musique de Puilboreau. Elle permet de gérer les élèves (mineurs et majeurs), leurs responsables légaux, et leurs inscriptions annuelles.

## Structure des tables

### 1. **Eleve**
Contient les informations sur les élèves (mineurs et majeurs).

**Champs principaux :**
- `id` : Identifiant unique
- `nom`, `prenom` : Identité de l'élève
- `date_naissance` : Date de naissance (utilisée pour calculer automatiquement `mineur`)
- `mineur` : Booléen calculé automatiquement (< 18 ans)
- `adresse_principale` : Adresse de l'élève
- `cycle_musical` : Niveau musical (I, II, ou autre)
- `telephone_portable`, `telephone_domicile`, `telephone_professionnel` : Coordonnées téléphoniques
- `email` : Email (nullable, surtout pour les majeurs)

### 2. **ResponsableLegal**
Contient les informations sur les représentants légaux (parents, tuteurs).

**Champs principaux :**
- `id` : Identifiant unique
- `nom`, `prenom` : Identité du responsable
- `telephone_portable` : Téléphone mobile (obligatoire)
- `telephone_professionnel` : Téléphone professionnel (optionnel)
- `email` : Email du responsable

### 3. **LienEleveRepresentant**
Table de liaison entre les élèves et leurs responsables légaux. Permet de gérer plusieurs responsables par élève avec des informations sur leur rôle.

**Champs principaux :**
- `id` : Identifiant unique
- `eleve_id` : Référence vers l'élève
- `representant_id` : Référence vers le responsable légal
- `type_responsable` : Type de relation ("responsable_legal_1", "responsable_legal_2")
- `est_principal` : Booléen indiquant le responsable principal
- `date_creation` : Date de création du lien

### 4. **Inscription**
Contient les inscriptions des élèves pour chaque année scolaire (correspond au formulaire d'inscription).

**Champs principaux :**
- `id` : Identifiant unique
- `eleve_id` : Référence vers l'élève
- `annee_scolaire` : Année scolaire (ex: "2025-2026")
- `date_inscription` : Date et heure de l'inscription
- `statut` : Statut de l'inscription ("en_attente", "validee", "refusee")
- `numero_contrat_assurance` : Numéro du contrat d'assurance responsabilité civile
- `coefficient_familial` : Coefficient appliqué ("coeff_1", "coeff_2", "coeff_3")
- `discipline_souhaitee` : Discipline choisie (Eveil/Labo/Cursus supplémentaire/Loisirs)
- `type_cours` : Détails du type de cours (Eveil 1 mercredi, Labo 1 mercredi, Parcours individuel...)
- `observations` : Notes supplémentaires
- `date_creation` : Date de création de l'inscription

## Relations

```
Eleve (1) ----< (N) LienEleveRepresentant (N) >---- (1) ResponsableLegal
  |
  |
  v
(1) ----< (N) Inscription
```

- Un **élève** peut avoir plusieurs **responsables légaux** (via LienEleveRepresentant)
- Un **responsable légal** peut représenter plusieurs **élèves**
- Un **élève** peut avoir plusieurs **inscriptions** (une par année scolaire)

## Valeurs possibles

### Statuts d'inscription
- `en_attente` : Inscription soumise mais pas encore traitée
- `validee` : Inscription acceptée
- `refusee` : Inscription refusée

### Coefficients familiaux
- `coeff_1` : Coefficient 1
- `coeff_2` : Coefficient 2
- `coeff_3` : Coefficient 3

### Types de responsable
- `responsable_legal_1` : Premier responsable légal
- `responsable_legal_2` : Deuxième responsable légal

### Disciplines
- Eveil
- Labo
- Cursus supplémentaire
- Loisirs
- Parcours individuel

## Règles métier

1. **Calcul automatique du statut mineur** : Le champ `mineur` est calculé automatiquement à partir de la `date_naissance` (< 18 ans).

2. **Responsables légaux** : 
   - Obligatoires pour les élèves mineurs
   - Non requis pour les élèves majeurs
   - Maximum 2 responsables légaux par élève

3. **Responsable principal** : Un seul responsable peut être marqué comme `est_principal = true` par élève.

4. **Inscriptions** : 
   - Chaque élève peut avoir plusieurs inscriptions (historique)
   - Une seule inscription active par année scolaire

5. **Coordonnées** :
   - Pour les mineurs : téléphones du responsable légal
   - Pour les majeurs : leurs propres coordonnées (avec téléphone professionnel optionnel)

## Commandes utiles

### Créer les tables
```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### Charger les fixtures de test
```bash
php bin/console doctrine:fixtures:load
```

## Diagramme UML

Voir le fichier `database-diagram.puml` pour le diagramme PlantUML complet de la base de données.

Pour générer l'image du diagramme :
```bash
plantuml database-diagram.puml
```
