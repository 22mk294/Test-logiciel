#METHODES DE TEST ET VALIDATION LOGICIELLE

## Les bases de test

pour tester de manière exhaustive et efficace le code, 
Il faut connaitre tous les cas possible à tester à partir 
des exigences et specifications dfonctionnells et non fonctionnelles

## Les classes ou les partitions d'équivalence

Une classe partion d'équivalance est un ensemble de valeurs d'entrée qui la donne la meme valeur de sortie

par exemple pour la fonction estMajeur, il y a trois classe d'équivalance;

1. Classe age majeur**[18,+ infini] => true**
2. Classe age mineur **[0, 18[ => false**
3. Classe age invalide **[infini, 0[ => Exception**

N.B chaque cas d'une classe d'équivalance est un cas de BASE

## Les cas limites
c'est une valeur qui se trouve entre deux classes d'équivalance consécutives

### Les cas d'exception
1.PHP_INT_MIN => Exception
2.PHP_INT_MAX => Exception
