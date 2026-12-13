--MANUEL DAVID MERCADO MENDIVIL
--250020053
--GRUPO: TIID31
--FECHA 09/07/2026


CREATE DATABASE AutoFix


--tabla categoria reffacciones 
create table Categoria_Refacciones_MDMM(
IDCategoria int identity (53,1) primary key,
NombreCategoria varchar (50) not null unique,
Estado varchar (50) default 'activo'
);

-- tabla vehiculos 
CREATE TABLE VEHICULOS_MDMM(
IDVehiculo INT IDENTITY (53,1) PRIMARY KEY,
Modelo VARCHAR (100) NOT NULL,
NumPlacas varchar (100) NOT NULL UNIQUE,
FechaIngreso DATETIME default getdate()
);

--TABLA REFACCIONES 
CREATE TABLE Refacciones_MDMM (
IDRefaccion INT IDENTITY (53,1)	PRIMARY KEY,
Descripcion Varchar (300) not null,
Precio numeric(9,2) CHECK(precio>0),
Inventario int check(Inventario>=0),
IDcategoria int,

CONSTRAINT FK_REFACCIONES_CATEGORIA_MDMM
FOREIGN KEY (IDCATEGORIA)
REFERENCES Categoria_Refacciones_MDMM(IDCATEGORIA)
);


CREATE TABLE OrdenServicio_MDMM(
FolioOrden int identity (53,1) PRIMARY KEY,
FechaApertura datetime DEFAULT GETDATE(),
IDVehiculo int 

Constraint FK_OrdenServicio_VeHiculos_MDMM
FOREIGN KEY (IDVehiculo)
REFERENCES VEHICULOS_MDMM(IDVehiculo)
);


CREATE TABLE Detalle_Reparacion_MDMM(
FolioOrden int,
IDRefaccion int,
 

constraint Pk_DetalleReparacion_Refacciones
PRIMARY KEY (FolioOrden,IDrefaccion),

constraint FK_DetalleReparacion_Refacciones_MDMM
FOREIGN KEY (IDRefaccion)
References Refacciones_MDMM(IDRefaccion),

CONSTRAINT FK_Detalle_Reparacion_OrdenServicio_MDMM
FOREIGN KEY (FolioOrden)
REFERENCES OrdenServicio_MDMM(FolioOrden),

PiesasUtilizadas int  not null Check(PiesasUtilizadas>1),
Costo numeric (9,2) not null
);
