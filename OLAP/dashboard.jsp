<%@ page session="true" contentType="text/html; charset=UTF-8" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib prefix="c" uri="http://java.sun.com/jstl/core" %>

<jp:mondrianQuery
  id="query01"
  jdbcDriver="com.mysql.cj.jdbc.Driver"
  jdbcUrl="jdbc:mysql://localhost/fpdwo?user=root&password="
  catalogUri="/WEB-INF/queries/fpdwo.xml"
>

WITH 

/* ===================== */
/*        NUMERIC        */
/* ===================== */

MEMBER [Measures].[TotalSales] AS 
    [Measures].[Total Sales]

MEMBER [Measures].[TotalOrders] AS 
    [Measures].[Total Orders]

MEMBER [Measures].[TotalQty] AS 
    [Measures].[Total Quantity]

MEMBER [Measures].[AvgDelivery] AS 
    [Measures].[Avg Delivery Days]


/* ===================== */
/*       ANALYTIC        */
/* ===================== */

/* 5. TOP STORE */
MEMBER [Measures].[TopStore] AS
    HEAD(
        ORDER(
            [Store].[Store].Members,
            [Measures].[Total Sales],
            BDESC
        ),
    1).ITEM(0).NAME

/* 6. TOP PRODUCT */
MEMBER [Measures].[TopProduct] AS
    HEAD(
        ORDER(
            [Product].[Product].Members,
            [Measures].[Total Quantity],
            BDESC
        ),
    1).ITEM(0).NAME

/* 7. BEST MONTH with YEAR */
MEMBER [Measures].[BestMonth] AS
    (
        HEAD(
            ORDER(
                [Time].[Month].Members,
                [Measures].[Total Orders],
                BDESC
            ), 1
        ).ITEM(0).PARENT.NAME
        || ' '
        || HEAD(
            ORDER(
                [Time].[Month].Members,
                [Measures].[Total Orders],
                BDESC
            ), 1
        ).ITEM(0).NAME
    )

/* TOP TERRITORY */
MEMBER [Measures].[TopTerritory] AS
    HEAD(
        ORDER(
            [Territory].[Territory].Members,
            [Measures].[Total Sales],
            BDESC
        ),
    1).ITEM(0).NAME

/* FASTEST SHIP METHOD */
MEMBER [Measures].[FastestShipMethod] AS
    HEAD(
        ORDER(
            FILTER(
                [ShipMethod].[ShipMethod].Members,
                NOT ISEMPTY([Measures].[Avg Delivery Days])
            ),
            [Measures].[Avg Delivery Days],
            BASC
        ),
    1).ITEM(0).NAME

/* (2) RATA-RATA BIAYA PENGIRIMAN */
/* versi baru: rata-rata Freight (dari XML: Measure Freight AVG) */
MEMBER [Measures].[RataRataBiayaPengiriman] AS
    [Measures].[Rata-rata Biaya Pengiriman]

/* ===================== */
/*        OUTPUT         */
/* ===================== */

SELECT
{
    [Measures].[TotalSales],
    [Measures].[TotalOrders],
    [Measures].[TotalQty],
    [Measures].[AvgDelivery],
    [Measures].[TopStore],
    [Measures].[TopProduct],
    [Measures].[BestMonth],
    [Measures].[TopTerritory],
    [Measures].[FastestShipMethod],
    [Measures].[RataRataBiayaPengiriman]
} ON COLUMNS

FROM [SalesCube]

</jp:mondrianQuery>

<c:set var="title01" scope="session">Dashboard</c:set>
<jp:table id="table01" query="query01" />
