-- phpMyAdmin SQL Dump
-- version 3.4.10.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 09, 2012 at 02:18 AM
-- Server version: 5.0.95
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `irchart_testdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `fa`
--

CREATE TABLE IF NOT EXISTS `fa` (
  `ID` int(5) NOT NULL auto_increment,
  `Company` int(5) NOT NULL default '0',
  `Type` int(10) default NULL COMMENT 'which 1-4 quarter, or 0-full year results',
  `Audited` int(1) default '0' COMMENT '1-yes,0-no',
  `Status` int(10) default NULL,
  `Year` int(5) NOT NULL,
  `DateReleased` datetime default NULL,
  `DateQuarter` date default NULL COMMENT 'Date of the quarter',
  `Revenue` decimal(17,2) NOT NULL default '0.00',
  `EPS` decimal(17,4) NOT NULL default '0.0000',
  `EarningsBeforeTax` decimal(17,2) NOT NULL default '0.00',
  `COGS` decimal(17,2) NOT NULL default '0.00',
  `NetEarning` decimal(17,2) NOT NULL default '0.00',
  `NetProfitAttrSH` decimal(17,2) NOT NULL default '0.00',
  `Receivables` decimal(17,2) NOT NULL default '0.00',
  `Payable` decimal(17,2) NOT NULL default '0.00',
  `Interest` decimal(17,2) NOT NULL default '0.00',
  `RevenueTax` decimal(17,2) NOT NULL default '0.00',
  `Assets` decimal(17,2) NOT NULL default '0.00',
  `NonAssets` decimal(17,2) NOT NULL default '0.00',
  `Liability` decimal(17,2) NOT NULL default '0.00',
  `NonLiability` decimal(17,2) NOT NULL default '0.00',
  `Equity` decimal(17,2) NOT NULL default '0.00',
  `EquityAttrSH` decimal(17,3) NOT NULL default '0.000',
  `FixedAsset` decimal(17,2) NOT NULL default '0.00',
  `Inventory` decimal(17,2) NOT NULL default '0.00',
  `Cash` decimal(17,2) NOT NULL default '0.00',
  `CurrentPrice` decimal(17,3) NOT NULL default '0.000' COMMENT 'Last price of the year',
  `52High` decimal(17,3) NOT NULL default '0.000',
  `52Low` decimal(17,3) NOT NULL default '0.000',
  `IssuedShares` decimal(17,2) NOT NULL default '0.00',
  `Dividend` decimal(17,5) NOT NULL default '0.00000',
  `CountryFrom` int(11) NOT NULL default '1',
  `CountryListed` int(11) NOT NULL default '1',
  `Conversion` decimal(17,5) NOT NULL default '1.00000',
  `ConversionComments` varchar(50) NOT NULL COMMENT 'where the conversion is extracted',
  `Date_Created` date default NULL,
  `Remarks` varchar(255) NOT NULL,
  PRIMARY KEY  (`ID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=181 ;

--
-- Dumping data for table `fa`
--

INSERT INTO `fa` (`ID`, `Company`, `Type`, `Audited`, `Status`, `Year`, `DateReleased`, `DateQuarter`, `Revenue`, `EPS`, `EarningsBeforeTax`, `COGS`, `NetEarning`, `NetProfitAttrSH`, `Receivables`, `Payable`, `Interest`, `RevenueTax`, `Assets`, `NonAssets`, `Liability`, `NonLiability`, `Equity`, `EquityAttrSH`, `FixedAsset`, `Inventory`, `Cash`, `CurrentPrice`, `52High`, `52Low`, `IssuedShares`, `Dividend`, `CountryFrom`, `CountryListed`, `Conversion`, `ConversionComments`, `Date_Created`, `Remarks`) VALUES
(157, 35, 0, 1, 0, 2010, '2011-06-03 00:00:00', '2010-12-31', '12980447000.00', '0.0720', '282036000.00', '13323737000.00', '237346000.00', '234469000.00', '1366078000.00', '1596540000.00', '138402000.00', '44690000.00', '4026149000.00', '8405927000.00', '5469762000.00', '3425070000.00', '3537244000.00', '3524166000.000', '7663357000.00', '430849000.00', '1923777000.00', '2.090', '0.000', '0.000', '3234778000.00', '0.00000', 2, 2, '1.00000', '', '2011-12-07', ''),
(158, 35, 0, 1, 0, 2009, '2010-05-27 00:00:00', '2009-12-31', '11340910000.00', '0.2530', '491832000.00', '12220304000.00', '522948000.00', '520039000.00', '1511110000.00', '1470132000.00', '68148000.00', '-31116000.00', '4736717000.00', '3815157000.00', '5564472000.00', '2275840000.00', '711562000.00', '699693000.000', '3149827000.00', '384916000.00', '2449362000.00', '2.160', '0.000', '0.000', '2053598000.00', '0.00000', 2, 2, '1.00000', '', '2011-12-07', ''),
(159, 35, 0, 1, 0, 2008, '2009-05-29 00:00:00', '2008-12-31', '15035303000.00', '0.1460', '264661000.00', '15198257000.00', '245697000.00', '244312000.00', '1601393000.00', '1596536000.00', '60770000.00', '19086000.00', '6607602000.00', '3471982000.00', '4961214000.00', '987270000.00', '4131100000.00', '4119822000.000', '2490242000.00', '379730000.00', '2940623000.00', '2.330', '0.000', '0.000', '1670996000.00', '0.00000', 2, 2, '1.00000', '', '2011-12-07', ''),
(160, 35, 0, 1, 0, 2007, '2008-05-30 00:00:00', '2007-12-31', '14630231000.00', '0.5800', '840911000.00', '14357514000.00', '852743000.00', '851418000.00', '170109200.00', '1857688000.00', '46886000.00', '29590000.00', '7095054000.00', '2966927000.00', '5256045000.00', '4805936000.00', '3945949000.00', '1670992000.000', '2061118000.00', '365266000.00', '4434338000.00', '3.240', '0.000', '0.000', '1466713000.00', '0.02500', 2, 2, '1.00000', '', '2011-12-07', '');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
