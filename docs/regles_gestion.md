# Règles de gestion

- Une tournée part d'un dépôt, va dans une zone et revient au dépôt.
- La distance d'une tournée aller-retour est enregistrée pour chaque couple dépôt-zone.
- Une tournée a un seul livreur et une seule moto. Le livreur peut changer de moto pour une autre tournée, mais pas pendant la tournée.
- La date de fin doit être après la date de début. La recette et le carburant ne peuvent pas être négatifs.
- Une panne concerne une moto et a une date de début et une date de fin. La moto n'est pas disponible pendant ces dates.
- Le versement d'une moto pour la journée correspond à ses recettes de la journée.
- Le salaire utilise le taux de 25 % si le versement atteint le minimum, sinon celui de 8 %.
- Les paramètres du salaire sont gardés par date pour que les anciens calculs ne changent pas.
- L'application doit empêcher un livreur d'avoir deux tournées en même temps.
