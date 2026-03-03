# Entity
# Entity Figure
 type abstract Figure =Classe
 Debut
  protege cote:entier 
  public Figure()
  Debut 
  Fin
  public Figure(D cote:entier)
  Debut 
    this.setCote(cote)
  Fin
 ## Getters et Setters
 public fonction getCote():entier
 Debut
   retourner this.cote
 Fin

 public procedure setCote(D cote:entier)
 Debut
    this.cote<--cote
 Fin

  public abstract fonction perimetre():entier
  public abstract fonction surface():entier
  
  

FinClasse
# Entity Carre 
 type Carre =Classe Herite Figure 
 Debut
  public Carre()
  Debut 
  Fin
  public Carre(D cote:entier)
  Debut 
   /* 
        Represente un objet parent dans une classe Fille
         super ==> Java,JavaScript..
         parent ==> PHP
         base ==> C++ 
    */
    super.cote<--cote
  Fin

  public fonction perimetre():entier
   Debut 
    retourner this.cote * 4
  Fin
   public fonction surface():entier
   Debut 
    retourner this.cote * this.cote
  Fin

 FinClasse