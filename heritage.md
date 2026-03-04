# Entity
# Entity Figure
 type abstract Figure =Classe
 Debut
  protege cote:entier 
  //Constructeur par defaut
  protege Figure()
  Debut 
  Fin
    //Constructeur avec  parametre
  protege Figure(D cote:entier)
  Debut 
    this.setCote(cote)
  Fin
 ## Getters et Setters ==> Methodes concretes
 public fonction getCote():entier
 Debut
   retourner this.cote
 Fin

 public procedure setCote(D cote:entier)
 Debut
    this.cote<--cote
 Fin
 ##  Methodes abstract
  public abstract fonction perimetre():entier
  public abstract fonction surface():entier
  
  public fonction toString():chaine
   Debut 
     retourner "Cote :",this.cote," Surface: ",this.surface(),"Perimetre :",this.perimetre()
  Fin
 FinClasse

FinClasse
# Entity Carre 
 type  Carre =Classe Herite Figure 
 Debut
  public Carre()
    Debut 
     super() //Constructeur du parent
   Fin
  public Carre(D cote:entier)
  Debut 
   /* 
        Represente un objet parent dans une classe Fille
         super ==> Java,JavaScript..
         parent ==> PHP
         base ==> C++ 
    */
    super(cote)
  Fin

  
 ##  Redefinition des Methodes 
   public fonction toString():chaine
   Debut 
     retourner super.toString()," Diagonale: ",this.diagonale()
   Fin

  public fonction perimetre():entier
    Debut 
      retourner this.cote * 4
    Fin
    public fonction surface():entier
    Debut 
      retourner this.cote * this.cote
    Fin


 public fonction hauteur():entier
   Debut 
     retourner sqrt(2*sqr(this.cote))
  Fin

 FinClasse


 # Entity Triangle 
 type  Triangle =Classe Herite Figure 
 Debut
  public Triangle()
    Debut 
     super() //Constructeur du parent
   Fin
  public Triangle(D cote:entier)
  Debut 
   /* 
        Represente un objet parent dans une classe Fille
         super ==> Java,JavaScript..
         parent ==> PHP
         base ==> C++ 
    */
    super(cote)
  Fin

 ##  Redefinition des Methodes 
  public fonction toString():chaine
   Debut 
     retourner super.toString()," Hauteur: ",this.hauteur()
   Fin

  public fonction perimetre():entier
    Debut 
      retourner  ...
    Fin
    public fonction surface():entier
    Debut 
      retourner ...
    Fin


 public fonction hauteur():entier
   Debut 
     retourner .....
  Fin
 FinClasse

 
# App 
const N=100
type TabFigure=tableau[1..N]Figure
type App=Classe
Debut
    prive App()
    Debut 
    Fin
    public static procedure  main()
    var i,choix:entier typeFig:entier
        figures:TabFigure nbreFig:entier
    Debut
    nbreFig<--0
       faire
          Ecrire("1-Ajouter Figure")
          Ecrire("2-Lister Figure")
          Ecrire("3-Quitter")
          lire(choix)
          cas  (choix) vaut
            1: //Ajouter Figure
              Ecrire("Entrer le cote ")
              lire(cote)
              Ecrire("1-Carre;2-Triangle")
              lire(typeFig)
              
              si(typeFig=1) alors
                  nbreFig<--nbreFig +1 
                  //Fille vers une Mere
                   figures[nbreFig]<--new Carre(cote)
              sinon 
                 si(typeFig=2) alors
                   nbreFig<--nbreFig +1  
                    figures[nbreFig]<--new Triangle()
                    figures[nbreFig].setCote(cote)
                 sinon
                   Ecrire ("Mauvais")
                 Fsi
            2: //Lister les Figures
                pour(i<-1;i<=nbreFig;i<-i+1) faire
                   Ecrire(figures[i].toString())
                Fpour
                 
          FinCas
          
       Tantque(choix!=3)
    Fin
FinClasse
